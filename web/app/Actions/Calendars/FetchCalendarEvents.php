<?php

declare(strict_types=1);

namespace App\Actions\Calendars;

use App\Enums\CalendarColor;
use App\Models\CalendarFeed;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use DateTimeZone;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Sabre\VObject\Component\VEvent;
use Sabre\VObject\DateTimeParser;
use Sabre\VObject\Reader;
use Throwable;

class FetchCalendarEvents
{
    public const int CACHED_RANGES = 6;

    /**
     * @return Collection<int, array{
     *     feed_id: int,
     *     feed_name: string,
     *     feed_color: CalendarColor|string,
     *     title: string,
     *     location: string|null,
     *     description: string|null,
     *     url: string|null,
     *     starts_at: CarbonImmutable,
     *     ends_at: CarbonImmutable|null,
     *     all_day: bool,
     *     response_status: string|null
     * }>
     */
    public function handle(CalendarFeed $feed, int $days = 30, ?CarbonImmutable $from = null): Collection
    {
        $range = $from === null ? null : $this->rangeKey($feed, $from, $days);

        if ($range !== null && ($cached = $this->cachedEvents($feed, $range)) !== null) {
            return $cached;
        }

        $body = $this->body($feed);

        if ($body === null) {
            return collect();
        }

        try {
            $events = $this->parse($body, $feed, $from ?? CarbonImmutable::now($this->timezoneName($feed)), $days);
        } catch (Throwable $exception) {
            $feed->fetched($exception);

            return collect();
        }

        if ($range !== null) {
            $this->cacheEvents($feed, $range, $events);
        }

        return $events;
    }

    public static function cacheKey(CalendarFeed $feed): string
    {
        return "calendar-feed-events:{$feed->id}";
    }

    /**
     * @return Collection<int, array{
     *     feed_id: int,
     *     feed_name: string,
     *     feed_color: CalendarColor|string,
     *     title: string,
     *     location: string|null,
     *     description: string|null,
     *     url: string|null,
     *     starts_at: CarbonImmutable,
     *     ends_at: CarbonImmutable|null,
     *     all_day: bool,
     *     response_status: string|null
     * }>
     */
    public function parse(string $ics, CalendarFeed $feed, CarbonImmutable $from, int $days = 30): Collection
    {
        $timezone = new DateTimeZone($this->timezoneName($feed));
        $from = $from->setTimezone($timezone);
        $until = $from->addDays($days);
        $calendar = Reader::read($ics);
        $expandedCalendar = $calendar->expand($from, $until, $timezone);

        return collect($expandedCalendar->select('VEVENT'))
            ->filter(fn ($event) => $event instanceof VEvent && isset($event->DTSTART))
            ->map(fn (VEvent $event) => $this->eventData($event, $feed, $timezone))
            ->sortBy('starts_at')
            ->values();
    }

    /**
     * @return array{
     *     feed_id: int,
     *     feed_name: string,
     *     feed_color: CalendarColor|string,
     *     title: string,
     *     location: string|null,
     *     description: string|null,
     *     url: string|null,
     *     starts_at: CarbonImmutable,
     *     ends_at: CarbonImmutable|null,
     *     all_day: bool,
     *     response_status: string|null
     * }
     */
    private function eventData(VEvent $event, CalendarFeed $feed, DateTimeZone $timezone): array
    {
        $responseStatus = $this->responseStatus($event, $feed);

        return [
            'feed_id' => $feed->id,
            'feed_name' => $feed->name,
            'feed_color' => $feed->color,
            'title' => blank((string) ($event->SUMMARY ?? '')) ? __('Untitled event') : (string) $event->SUMMARY,
            'location' => blank((string) ($event->LOCATION ?? '')) ? null : (string) $event->LOCATION,
            'description' => $this->description((string) ($event->DESCRIPTION ?? '')),
            'url' => $this->url((string) ($event->URL ?? '')),
            'starts_at' => $this->carbon($event->DTSTART->getDateTime($timezone), $timezone),
            'ends_at' => $this->endDate($event, $timezone),
            'all_day' => ! $event->DTSTART->hasTime(),
            'response_status' => $responseStatus,
        ];
    }

    private function description(string $description): ?string
    {
        $description = trim(html_entity_decode(strip_tags(preg_replace('~<br\s*/?>|</p>~i', "\n", $description))));

        return $description === '' ? null : $description;
    }

    private function url(string $url): ?string
    {
        $url = trim($url);

        return filter_var($url, FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $url) ? $url : null;
    }

    private function endDate(VEvent $event, DateTimeZone $timezone): ?CarbonImmutable
    {
        if (isset($event->DTEND)) {
            return $this->carbon($event->DTEND->getDateTime($timezone), $timezone);
        }

        if (isset($event->DURATION)) {
            return $this->carbon($event->DTSTART->getDateTime($timezone), $timezone)
                ->add(DateTimeParser::parseDuration((string) $event->DURATION));
        }

        return null;
    }

    private function carbon(DateTimeInterface $dateTime, DateTimeZone $timezone): CarbonImmutable
    {
        return CarbonImmutable::instance($dateTime)->setTimezone($timezone);
    }

    private function responseStatus(VEvent $event, CalendarFeed $feed): ?string
    {
        if (! isset($event->ATTENDEE)) {
            return null;
        }

        $emails = $this->teamMemberEmails($feed);

        if ($emails->isEmpty()) {
            return null;
        }

        foreach ($event->ATTENDEE as $attendee) {
            $attendeeEmail = mb_strtolower(preg_replace('/^mailto:/i', '', (string) $attendee->getValue()));

            if ($emails->doesntContain($attendeeEmail)) {
                continue;
            }

            return isset($attendee['PARTSTAT'])
                ? strtoupper((string) $attendee['PARTSTAT'])
                : null;
        }

        return null;
    }

    /** @return Collection<int, string> */
    private function teamMemberEmails(CalendarFeed $feed): Collection
    {
        $feed->loadMissing('team.members');

        return $feed->team->members
            ->pluck('email')
            ->map(fn (string $email): string => mb_strtolower($email))
            ->filter()
            ->values();
    }

    private function rangeKey(CalendarFeed $feed, CarbonImmutable $from, int $days): string
    {
        return $from->setTimezone($this->timezoneName($feed))->toIso8601String() . '/' . $days;
    }

    /**
     * @return Collection<int, array{
     *     feed_id: int,
     *     feed_name: string,
     *     feed_color: CalendarColor|string,
     *     title: string,
     *     location: string|null,
     *     description: string|null,
     *     url: string|null,
     *     starts_at: CarbonImmutable,
     *     ends_at: CarbonImmutable|null,
     *     all_day: bool,
     *     response_status: string|null
     * }>|null
     */
    private function cachedEvents(CalendarFeed $feed, string $range): ?Collection
    {
        $cached = $this->cached($feed);

        if ($cached['ics_fetched_at'] !== $feed->ics_fetched_at?->getTimestamp() || ! isset($cached['ranges'][$range])) {
            return null;
        }

        $timezone = new DateTimeZone($this->timezoneName($feed));

        return new Collection(array_map(
            fn (array $event): array => $this->cachedEventData($event, $feed, $timezone),
            $cached['ranges'][$range],
        ));
    }

    /** @return array{ics_fetched_at: int|null, ranges: array<string, list<array{title: string, location: string|null, description?: string|null, url?: string|null, starts_at: string, ends_at: string|null, all_day: bool, response_status: string|null}>>} */
    private function cached(CalendarFeed $feed): array
    {
        return Cache::get(self::cacheKey($feed), fn (): array => ['ics_fetched_at' => null, 'ranges' => []]);
    }

    /**
     * @param  array{title: string, location: string|null, description?: string|null, url?: string|null, starts_at: string, ends_at: string|null, all_day: bool, response_status: string|null}  $event
     * @return array{
     *     feed_id: int,
     *     feed_name: string,
     *     feed_color: CalendarColor|string,
     *     title: string,
     *     location: string|null,
     *     description: string|null,
     *     url: string|null,
     *     starts_at: CarbonImmutable,
     *     ends_at: CarbonImmutable|null,
     *     all_day: bool,
     *     response_status: string|null
     * }
     */
    private function cachedEventData(array $event, CalendarFeed $feed, DateTimeZone $timezone): array
    {
        return [
            'feed_id' => $feed->id,
            'feed_name' => $feed->name,
            'feed_color' => $feed->color,
            'title' => $event['title'],
            'location' => $event['location'],
            'description' => $event['description'] ?? null,
            'url' => $event['url'] ?? null,
            'starts_at' => CarbonImmutable::parse($event['starts_at'])->setTimezone($timezone),
            'ends_at' => $event['ends_at'] === null ? null : CarbonImmutable::parse($event['ends_at'])->setTimezone($timezone),
            'all_day' => $event['all_day'],
            'response_status' => $event['response_status'],
        ];
    }

    /**
     * @param  Collection<int, array{
     *     feed_id: int,
     *     feed_name: string,
     *     feed_color: CalendarColor|string,
     *     title: string,
     *     location: string|null,
     *     description: string|null,
     *     url: string|null,
     *     starts_at: CarbonImmutable,
     *     ends_at: CarbonImmutable|null,
     *     all_day: bool,
     *     response_status: string|null
     * }>  $events
     */
    private function cacheEvents(CalendarFeed $feed, string $range, Collection $events): void
    {
        $fetchedAt = $feed->ics_fetched_at?->getTimestamp();

        if ($fetchedAt === null) {
            return;
        }

        $cached = $this->cached($feed);
        $ranges = $cached['ics_fetched_at'] === $fetchedAt ? $cached['ranges'] : [];

        unset($ranges[$range]);

        $ranges[$range] = $events->map(fn (array $event): array => [
            'title' => $event['title'],
            'location' => $event['location'],
            'description' => $event['description'],
            'url' => $event['url'],
            'starts_at' => $event['starts_at']->toIso8601String(),
            'ends_at' => $event['ends_at']?->toIso8601String(),
            'all_day' => $event['all_day'],
            'response_status' => $event['response_status'],
        ])->values()->all();

        Cache::put(self::cacheKey($feed), [
            'ics_fetched_at' => $fetchedAt,
            'ranges' => array_slice($ranges, -self::CACHED_RANGES, preserve_keys: true),
        ], now()->addDay());
    }

    private function timezoneName(CalendarFeed $feed): string
    {
        return $feed->team?->timezone ?? 'America/Chicago';
    }

    private function body(CalendarFeed $feed): ?string
    {
        $ics = $feed->storedIcs();

        if ($ics !== null || $feed->isFailing()) {
            return $ics;
        }

        return (new RefreshCalendarFeed)->handle($feed);
    }
}
