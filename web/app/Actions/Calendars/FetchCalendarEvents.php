<?php

declare(strict_types=1);

namespace App\Actions\Calendars;

use App\Enums\CalendarColor;
use App\Models\CalendarFeed;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use DateTimeZone;
use Dom\Element;
use Dom\HTMLDocument;
use Dom\Node;
use Dom\Text;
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
     *     uid: string|null,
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
     *     uid: string|null,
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
     *     uid: string|null,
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
            'uid' => blank($uid = $this->text($event->UID ?? '')) ? null : $uid,
            'title' => blank($title = $this->text($event->SUMMARY ?? '')) ? __('Untitled event') : $title,
            'location' => blank($location = $this->text($event->LOCATION ?? '')) ? null : $location,
            'description' => $this->description($notes = $this->text($event->DESCRIPTION ?? '')),
            'url' => $this->url($this->text($event->URL ?? '')) ?? $this->linkIn($notes),
            'starts_at' => $this->carbon($event->DTSTART->getDateTime($timezone), $timezone),
            'ends_at' => $this->endDate($event, $timezone),
            'all_day' => ! $event->DTSTART->hasTime(),
            'response_status' => $responseStatus,
        ];
    }

    private function text(mixed $value): string
    {
        return mb_scrub(trim((string) $value), 'UTF-8');
    }

    private function description(string $notes): ?string
    {
        $text = $this->isHtml($notes) ? $this->htmlText($this->htmlBody($notes)) : $this->plainText($notes);
        $text = preg_replace(['~[^\S\n]+~u', '~ ?\n ?~', '~\n{3,}~'], [' ', "\n", "\n\n"], $text);
        $text = trim($text);

        return $text === '' ? null : $text;
    }

    private function plainText(string $notes): string
    {
        return preg_replace([
            '~^[ \t]*[_=-]{5,}[ \t]*$~m',
            '~(\S+)<mailto:\1>~i',
            '~(?<=\S)<((?:https?|mailto):[^\s<>]+)>~i',
        ], [
            '',
            '$1',
            ' ($1)',
        ], str_replace("\r\n", "\n", $notes));
    }

    private function linkIn(string $notes): ?string
    {
        $links = [];

        if ($this->isHtml($notes)) {
            $body = $this->htmlBody($notes);

            foreach ($body->querySelectorAll('a[href]') as $anchor) {
                $links[] = $anchor->getAttribute('href') ?? '';
            }

            $notes = $this->htmlText($body);
        }

        preg_match_all('~https?://[^\s<>"\']+~i', $notes, $matches);

        foreach ($matches[0] as $link) {
            $links[] = $this->withoutTrailingPunctuation($link);
        }

        return collect($links)
            ->map(fn (string $link): ?string => $this->url($link))
            ->filter()
            ->sortBy(fn (string $url): int => match (true) {
                (bool) preg_match('~^https?://([a-z0-9-]+\.)*(zoom\.us/[jw]/|teams\.microsoft\.com/(l/meetup-join|meet)/|teams\.live\.com/meet/|meet\.google\.com/|webex\.com/|meet\.goto\.com/|whereby\.com/)~i', $url) => 0,
                (bool) preg_match('~^https?://(calendar\.google\.com/|www\.google\.com/calendar/|aka\.ms/|teams\.microsoft\.com/meetingOptions|applications\.zoom\.us/|support\.|help\.)~i', $url) => 2,
                default => 1,
            })
            ->first();
    }

    private const HTML_TAGS = 'a|abbr|address|article|aside|b|bdi|bdo|big|blockquote|body|br|caption|center|cite|code|col|colgroup|dd|del|details|dfn|div|dl|dt|em|figcaption|figure|font|footer|h[1-6]|head|header|hr|html|i|img|ins|kbd|label|li|link|main|mark|meta|nav|nobr|ol|p|picture|pre|q|s|samp|section|small|source|span|strike|strong|style|sub|summary|sup|table|tbody|td|tfoot|th|thead|time|title|tr|tt|u|ul|var|wbr|html-blob|script|[a-z][a-z0-9]*:[a-z][a-z0-9-]*';

    private const HTML_BLOCKS = 'address|article|aside|blockquote|br|dd|details|div|dl|dt|figcaption|figure|footer|h[1-6]|header|hr|li|main|nav|ol|p|pre|section|summary|table|tr|ul';

    private function isHtml(string $notes): bool
    {
        return preg_match('~<!--|<!doctype|<\?xml|</?(?:' . self::HTML_TAGS . ')(?=[\s/>])[^<>]*>~i', $notes) === 1;
    }

    private function htmlBody(string $notes): Element
    {
        $notes = preg_replace('~<(?!!--|!doctype|\?xml|/?(?:' . self::HTML_TAGS . ')(?=[\s/>]))~i', '&lt;', $notes);

        if (! preg_match('~<(?:' . self::HTML_BLOCKS . ')(?=[\s/>])~i', $notes)) {
            $notes = str_replace(["\r\n", "\n"], '<br>', $notes);
        }

        $document = HTMLDocument::createFromString('<!DOCTYPE html><body>' . $notes, LIBXML_NOERROR, 'UTF-8');

        return $document->body ?? $document->createElement('body');
    }

    private function htmlText(Node $node): string
    {
        $text = '';

        foreach ($node->childNodes as $child) {
            if ($child instanceof Text) {
                $text .= preg_replace('~[\s\x{a0}]+~u', ' ', $child->data);
            } elseif ($child instanceof Element) {
                $name = strtolower($child->localName);

                $text .= match (true) {
                    in_array($name, ['script', 'style', 'head', 'title'], true) => '',
                    $name === 'br' => "\n",
                    in_array($name, ['td', 'th'], true) => $this->htmlText($child) . ' ',
                    preg_match('~^(?:' . self::HTML_BLOCKS . ')$~', $name) === 1 => "\n" . $this->htmlText($child) . "\n",
                    default => $this->htmlText($child),
                };
            }
        }

        return preg_replace("~\n{2,}~", "\n", $text);
    }

    private function withoutTrailingPunctuation(string $link): string
    {
        $pairs = [')' => '(', ']' => '[', '}' => '{'];

        while ($link !== '') {
            $last = substr($link, -1);

            if (str_contains('.,;:!?\'"', $last)) {
                $link = substr($link, 0, -1);
            } elseif (isset($pairs[$last]) && substr_count($link, $pairs[$last]) < substr_count($link, $last)) {
                $link = substr($link, 0, -1);
            } else {
                break;
            }
        }

        return $link;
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
     *     uid: string|null,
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

    /** @return array{ics_fetched_at: int|null, ranges: array<string, list<array{uid?: string|null, title: string, location: string|null, description?: string|null, url?: string|null, starts_at: string, ends_at: string|null, all_day: bool, response_status: string|null}>>} */
    private function cached(CalendarFeed $feed): array
    {
        return Cache::get(self::cacheKey($feed), fn (): array => ['ics_fetched_at' => null, 'ranges' => []]);
    }

    /**
     * @param  array{uid?: string|null, title: string, location: string|null, description?: string|null, url?: string|null, starts_at: string, ends_at: string|null, all_day: bool, response_status: string|null}  $event
     * @return array{
     *     feed_id: int,
     *     feed_name: string,
     *     feed_color: CalendarColor|string,
     *     uid: string|null,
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
            'uid' => $event['uid'] ?? null,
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
     *     uid: string|null,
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
            'uid' => $event['uid'],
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
