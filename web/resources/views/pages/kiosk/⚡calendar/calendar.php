<?php

use App\Actions\Calendars\FetchCalendarEvents;
use App\Enums\CalendarColor;
use App\Enums\CalendarEventStyle;
use App\Enums\CalendarView;
use App\Livewire\Traits\WithKioskTeam;
use App\Models\CalendarFeed;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Layout('layouts::kiosk')] class extends Component
{
    use WithKioskTeam;

    #[Url]
    public string $focusedDate = '';

    #[Url(as: 'format')]
    public string $chosenFormat = '';

    public string $format = '';

    public array $selectedFeeds = [];

    #[Locked]
    public string $renderedOn = '';

    public function mount(): void
    {
        $this->focusedDate = $this->renderedOn = CarbonImmutable::now($this->timezoneName())->toDateString();

        $view = CalendarView::tryFrom($this->chosenFormat);

        if ($view === null || $view === CalendarView::Automatic) {
            $this->chosenFormat = '';
            $view = $this->team->calendar_view;
        }

        $this->format = $view === CalendarView::Automatic ? '' : $view->value;

        $this->selectedFeeds = $this->feeds->pluck('id')->toArray();
    }

    public function hydrate(): void
    {
        $today = CarbonImmutable::now($this->timezoneName())->toDateString();

        if ($this->renderedOn !== $today && $this->focusedDate === $this->renderedOn) {
            $this->focusedDate = $today;
        }

        $this->renderedOn = $today;
    }

    /** @return EloquentCollection<int, CalendarFeed> */
    #[Computed]
    public function feeds(): EloquentCollection
    {
        $team = $this->team->loadMissing('members');

        // Each feed reads its team's timezone and members; hand them the one already loaded
        return $team
            ->calendarFeeds()
            ->orderBy('name')
            ->get()
            ->each(fn (CalendarFeed $feed): CalendarFeed => $feed->setRelation('team', $team));
    }

    /**
     * Feeds that failed their most recent fetch. Reads the events for the
     * current format first so fetches run before health is checked, keeping
     * the banner in sync with this render instead of the previous one.
     *
     * @return EloquentCollection<int, CalendarFeed>
     */
    #[Computed]
    public function failedFeeds(): EloquentCollection
    {
        match ($this->format) {
            'day' => $this->dayEvents,
            'week' => $this->weekEvents,
            'month' => $this->monthEvents,
            default => null,
        };

        return $this->feeds
            ->whereIn('id', $this->selectedFeeds)
            ->filter(fn (CalendarFeed $feed): bool => $feed->isFailing())
            ->values();
    }

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function dayEvents(): array
    {
        return $this->eventsForRange($this->focusedDate(), 1);
    }

    /** @return array{date: CarbonImmutable, events: array<int, array<string, mixed>>, is_today: bool} */
    #[Computed]
    public function day(): array
    {
        $date = $this->focusedDate();

        return [
            'date' => $date,
            'events' => $this->dayEvents,
            'is_today' => $date->isSameDay(CarbonImmutable::now($this->timezoneName())),
        ];
    }

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function dayAllDayEvents(): array
    {
        return collect($this->dayEvents)
            ->filter(fn (array $event): bool => $event['all_day'])
            ->values()
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function dayTimedEvents(): array
    {
        $dayStartsAt = $this->focusedDate()->startOfDay();
        $dayEndsAt = $this->focusedDate()->endOfDay();

        return collect($this->dayEvents)
            ->reject(fn (array $event): bool => $event['all_day'])
            ->map(function (array $event) use ($dayEndsAt, $dayStartsAt): array {
                $endsAt = $event['ends_at'] instanceof CarbonImmutable ? $event['ends_at'] : $event['starts_at']->addMinutes(30);
                $startsAfterMidnight = $event['starts_at']->lessThan($dayStartsAt) ? 0 : $this->wallClockMinutes($event['starts_at']);
                $endsAfterMidnight = $endsAt->greaterThan($dayEndsAt) ? 1440 : $this->wallClockMinutes($endsAt);

                if ($endsAfterMidnight <= $startsAfterMidnight && $endsAt->greaterThan($event['starts_at'])) {
                    $countFrom = $event['starts_at']->lessThan($dayStartsAt) ? $dayStartsAt : $event['starts_at'];
                    $endsAfterMidnight = min(1440, $startsAfterMidnight + (int) round($countFrom->diffInMinutes($endsAt)));
                }

                $duration = max(15, $endsAfterMidnight - $startsAfterMidnight);

                return [
                    ...$event,
                    'timeline_top' => ($startsAfterMidnight / 1440) * 100,
                    'timeline_height' => ($duration / 1440) * 100,
                    'timeline_starts' => $startsAfterMidnight,
                    'timeline_ends' => $startsAfterMidnight + max(30, $duration),
                ];
            })
            ->sortBy([['timeline_starts', 'asc'], ['timeline_ends', 'desc']])
            ->pipe(fn (Collection $events): array => $this->sideBySide($events->values()->all()));
    }

    #[Computed]
    public function dayNowMinutes(): ?int
    {
        if (! $this->day['is_today']) {
            return null;
        }

        $now = CarbonImmutable::now($this->timezoneName());

        return $now->hour * 60 + $now->minute;
    }

    #[Computed]
    public function dayScrollMinutes(): int
    {
        if ($this->dayNowMinutes !== null) {
            return max(0, $this->dayNowMinutes - 120);
        }

        $firstEvent = collect($this->dayTimedEvents)->min('timeline_starts');

        return $firstEvent === null ? 7 * 60 : max(0, $firstEvent - 60);
    }

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function weekEvents(): array
    {
        return $this->eventsForRange($this->weekStartsAt(), 7);
    }

    /** @return array<int, array{date: CarbonImmutable, events: array<int, array<string, mixed>>, is_today: bool}> */
    #[Computed]
    public function weekDays(): array
    {
        $events = collect($this->weekEvents);

        return collect(range(0, 6))
            ->map(function (int $offset) use ($events): array {
                $date = $this->weekStartsAt()->addDays($offset);

                return [
                    'date' => $date,
                    'events' => $events
                        ->filter(fn (array $event): bool => $this->occursOn($event, $date))
                        ->values()
                        ->all(),
                    'is_today' => $date->isSameDay(CarbonImmutable::now($this->timezoneName())),
                ];
            })
            ->all();
    }

    #[Computed]
    public function monthStartsAt(): CarbonImmutable
    {
        return $this->focusedDate()->startOfMonth();
    }

    /** @return array<int, array<string, mixed>> */
    #[Computed]
    public function monthEvents(): array
    {
        return $this->eventsForRange($this->monthGridStartsAt(), 42);
    }

    /** @return array<int, array{date: CarbonImmutable, events: array<int, array<string, mixed>>, is_today: bool, is_current_month: bool}> */
    #[Computed]
    public function monthDays(): array
    {
        $events = collect($this->monthEvents);
        $month = $this->monthStartsAt();

        return collect(range(0, 41))
            ->map(function (int $offset) use ($events, $month): array {
                $date = $this->monthGridStartsAt()->addDays($offset);

                return [
                    'date' => $date,
                    'events' => $events
                        ->filter(fn (array $event): bool => $this->occursOn($event, $date))
                        ->values()
                        ->all(),
                    'is_today' => $date->isSameDay(CarbonImmutable::now($this->timezoneName())),
                    'is_current_month' => $date->isSameMonth($month),
                ];
            })
            ->all();
    }

    /**
     * What a tap needs to open an event or a day without a round trip. Every
     * occurrence of a recurring event shares one copy of its notes, look and
     * calendar, so a long note on a daily event is sent once rather than per day.
     *
     * @return array{events: array<string, array<string, mixed>>, notes: array<string, string>, looks: array<string, array{look: string, class: string, style: string}>, feeds: array<int, array{calendar: string, color: string}>, days: array<string, array<string, mixed>>}
     */
    #[Computed]
    public function calendarIndex(): array
    {
        $events = match ($this->format) {
            'day' => $this->dayEvents,
            'week' => $this->weekEvents,
            'month' => $this->monthEvents,
            default => [],
        };

        $eventStyle = $this->team->calendar_event_style;
        $notes = [];
        $looks = [];
        $feeds = [];
        $indexed = [];

        foreach ($events as $event) {
            $details = $this->eventDetails($event);
            $description = Arr::pull($details, 'description');
            $feeds[$event['feed_id']] ??= Arr::only($details, ['calendar', 'color']);
            $look = [
                'look' => $eventStyle->lookFor($event),
                'class' => Arr::toCssClasses($eventStyle->classesFor($event)),
                'style' => CalendarEventStyle::cssVariables($event),
            ];
            $lookId = substr(md5(implode("\n", $look)), 0, 8);
            $notesId = $description === null ? null : substr(md5($description), 0, 12);

            $looks[$lookId] ??= $look;

            if ($notesId !== null) {
                $notes[$notesId] ??= $description;
            }

            $indexed[$this->eventKey($event)] = [...Arr::except($details, ['calendar', 'color']), 'feed' => $event['feed_id'], 'notes' => $notesId, 'look' => $lookId];
        }

        return [
            'events' => $indexed,
            'notes' => $notes,
            'looks' => $looks,
            'feeds' => $feeds,
            'days' => $this->format === 'month'
                ? collect($this->monthDays)
                    ->filter(fn (array $day): bool => count($day['events']) > 2)
                    ->mapWithKeys(fn (array $day): array => [$day['date']->toDateString() => $this->daySheet($day)])
                    ->all()
                : [],
        ];
    }

    public function updatedFormat(string $format): void
    {
        $this->chosenFormat = $format;
    }

    public function pickAutomaticView(bool $wide): void
    {
        if ($this->format === '') {
            $this->format = $wide ? CalendarView::Month->value : CalendarView::Week->value;
        }
    }

    public function openDay(string $date): void
    {
        $this->format = CalendarView::Day->value;
        $this->chosenFormat = $this->format;
        $this->focusedDate = $date;
        $this->focusedDate = $this->focusedDate()->toDateString();

        $this->clearCalendarState();
    }

    public function previous(): void
    {
        $this->focusedDate = match ($this->format) {
            'day' => $this->focusedDate()->subDay()->toDateString(),
            'month' => $this->focusedDate()->subMonthNoOverflow()->toDateString(),
            default => $this->weekStartsAt()->subWeek()->toDateString(),
        };

        $this->clearCalendarState();
    }

    public function next(): void
    {
        $this->focusedDate = match ($this->format) {
            'day' => $this->focusedDate()->addDay()->toDateString(),
            'month' => $this->focusedDate()->addMonthNoOverflow()->toDateString(),
            default => $this->weekStartsAt()->addWeek()->toDateString(),
        };

        $this->clearCalendarState();
    }

    public function current(): void
    {
        $this->focusedDate = CarbonImmutable::now($this->timezoneName())->toDateString();

        $this->clearCalendarState();
    }

    /** @param array{starts_at: CarbonImmutable, ends_at: CarbonImmutable|null, all_day: bool} $event */
    public function eventTimeRange(array $event, CarbonImmutable $date): string
    {
        if ($event['all_day']) {
            return __('All day');
        }

        if (! $event['ends_at'] instanceof CarbonImmutable || $event['ends_at']->lessThanOrEqualTo($event['starts_at'])) {
            return $event['starts_at']->format('g:i A');
        }

        $dayStartsAt = $date->startOfDay();
        $nextDayStartsAt = $dayStartsAt->addDay();

        if ($event['starts_at']->isSameDay($dayStartsAt)) {
            return $event['ends_at']->lessThanOrEqualTo($nextDayStartsAt) || $event['ends_at']->lessThan($event['starts_at']->addDay())
                ? $this->timeRange($event['starts_at'], $event['ends_at'])
                : __('From :time', ['time' => $event['starts_at']->format('g:i A')]);
        }

        return $event['ends_at']->lessThan($nextDayStartsAt)
            ? __('Until :time', ['time' => $event['ends_at']->format('g:i A')])
            : __('All day');
    }

    /** @return array{title: string, when: string, date: string|null, calendar: string, color: string, location: string|null, description: string|null} */
    public function eventDetails(array $event): array
    {
        $color = $event['feed_color'] instanceof CalendarColor ? $event['feed_color']->value : $event['feed_color'];

        return [
            'title' => $event['title'],
            ...$this->eventWhen($event),
            'calendar' => $event['feed_name'],
            'color' => $color,
            'location' => $event['location'] ?? null,
            'description' => $event['description'] ?? null,
        ];
    }

    /**
     * One occurrence of an event: its feed, UID and the start it was first
     * given (RECURRENCE-ID), so a moved occurrence keeps its own key even
     * when it lands on another occurrence's time. Events loaded for a view
     * carry this key already, made unique across the view.
     *
     * @param  array<string, mixed>  $event
     */
    public function eventKey(array $event): string
    {
        if (isset($event['key'])) {
            return $event['key'];
        }

        $identity = isset($event['uid'])
            ? $event['uid'] . "\n" . ($event['recurrence_id'] ?? $event['starts_at']->timestamp)
            : implode("\n", [
                $event['starts_at']->timestamp,
                $event['title'],
                $event['location'] ?? '',
                $event['ends_at']?->timestamp ?? '',
                $event['description'] ?? '',
            ]);

        return $event['feed_id'] . '-' . substr(md5($identity), 0, 16);
    }

    /**
     * @param  array{date: CarbonImmutable, events: array<int, array<string, mixed>>, is_today: bool}  $day
     * @return array<string, mixed>
     */
    private function daySheet(array $day): array
    {
        $date = $day['date'];
        $events = collect($day['events']);
        $feeds = $events->unique('feed_id');

        return [
            'date' => $date->toDateString(),
            'weekday' => $day['is_today'] ? __(':day · Today', ['day' => $date->format('l')]) : $date->format('l'),
            'title' => $date->format('F j'),
            'count' => trans_choice(':count event|:count events', $events->count()),
            'today' => $day['is_today'],
            'calendar' => $feeds->count() === 1 ? [
                'name' => __('All on :calendar', ['calendar' => $feeds->first()['feed_name']]),
                'color' => $this->eventDetails($feeds->first())['color'],
            ] : null,
            'groups' => $events
                ->groupBy(fn (array $event): string => match (true) {
                    $event['all_day'] || ! $event['starts_at']->isSameDay($date) => '',
                    $event['starts_at']->hour < 12 => __('Morning'),
                    $event['starts_at']->hour < 17 => __('Afternoon'),
                    default => __('Evening'),
                })
                ->map(fn (Collection $events, string $label): array => [
                    'label' => $label,
                    'rows' => $events->map(fn (array $event): array => [
                        'key' => $this->eventKey($event),
                        ...$this->daySheetTimes($event, $date),
                    ])->values()->all(),
                ])
                ->values()
                ->all(),
        ];
    }

    /** @return array{time: string, until: string|null} */
    private function daySheetTimes(array $event, CarbonImmutable $date): array
    {
        if ($event['all_day'] || ! $event['starts_at']->isSameDay($date)) {
            return ['time' => $this->eventTimeRange($event, $date), 'until' => null];
        }

        $endsToday = $event['ends_at'] instanceof CarbonImmutable
            && $event['ends_at']->greaterThan($event['starts_at'])
            && $event['ends_at']->lessThanOrEqualTo($date->startOfDay()->addDay());

        return [
            'time' => $event['starts_at']->format('g:i A'),
            'until' => $endsToday ? __('to :time', ['time' => $event['ends_at']->format('g:i A')]) : null,
        ];
    }

    private function wallClockMinutes(CarbonImmutable $time): int
    {
        return $time->hour * 60 + $time->minute;
    }

    /** @return array{when: string, date: string|null} */
    private function eventWhen(array $event): array
    {
        $startsAt = $event['starts_at'];
        $endsAt = $event['ends_at'];

        if ($event['all_day']) {
            $lastDay = $endsAt instanceof CarbonImmutable ? $endsAt->subDay() : $startsAt;

            return [
                'when' => __('All day'),
                'date' => $lastDay->greaterThan($startsAt)
                    ? $startsAt->format('l, F j') . ' – ' . $lastDay->format($lastDay->isSameMonth($startsAt) ? 'l, j' : 'l, F j')
                    : $startsAt->format('l, F j'),
            ];
        }

        if (! $endsAt instanceof CarbonImmutable || $endsAt->lessThanOrEqualTo($startsAt)) {
            return ['when' => $startsAt->format('g:i A'), 'date' => $startsAt->format('l, F j')];
        }

        if ($endsAt->lessThanOrEqualTo($startsAt->startOfDay()->addDay())) {
            $duration = $startsAt->diffForHumans($endsAt, ['syntax' => CarbonInterface::DIFF_ABSOLUTE, 'parts' => 2]);

            return [
                'when' => $this->timeRange($startsAt, $endsAt),
                'date' => $startsAt->format('l, F j') . ' · ' . $duration,
            ];
        }

        return [
            'when' => $startsAt->format('D, M j, g:i A') . ' – ' . $endsAt->format('D, M j, g:i A'),
            'date' => null,
        ];
    }

    private function timeRange(CarbonImmutable $startsAt, CarbonImmutable $endsAt): string
    {
        $startsAtFormat = $startsAt->format('A') === $endsAt->format('A')
            ? 'g:i'
            : 'g:i A';

        return $startsAt->format($startsAtFormat) . ' - ' . $endsAt->format('g:i A');
    }

    /** @param array{starts_at: CarbonImmutable, ends_at: CarbonImmutable|null} $event */
    private function occursOn(array $event, CarbonImmutable $date): bool
    {
        if ($event['starts_at']->isSameDay($date)) {
            return true;
        }

        return $event['ends_at'] instanceof CarbonImmutable
            && $event['starts_at']->lessThan($date->startOfDay())
            && $event['ends_at']->greaterThan($date->startOfDay());
    }

    /**
     * @param  array<int, array<string, mixed>>  $events
     * @return array<int, array<string, mixed>>
     */
    private function sideBySide(array $events): array
    {
        $placed = [];
        $group = [];
        $columnEnds = [];
        $groupEnds = 0;

        $finishGroup = function () use (&$placed, &$group, &$columnEnds): void {
            $columns = count($columnEnds);

            foreach ($group as $event) {
                $placed[] = [
                    ...$event,
                    'timeline_left' => ($event['timeline_column'] / $columns) * 100,
                    'timeline_width' => (1 / $columns) * 100,
                ];
            }

            $group = [];
            $columnEnds = [];
        };

        foreach ($events as $event) {
            if ($group !== [] && $event['timeline_starts'] >= $groupEnds) {
                $finishGroup();
            }

            $column = collect($columnEnds)->search(fn (int $endsAt): bool => $endsAt <= $event['timeline_starts']);
            $column = $column === false ? count($columnEnds) : $column;

            $columnEnds[$column] = $event['timeline_ends'];
            $group[] = [...$event, 'timeline_column' => $column];
            $groupEnds = max($groupEnds, $event['timeline_ends']);
        }

        if ($group !== []) {
            $finishGroup();
        }

        return $placed;
    }

    private function weekStartsAt(): CarbonImmutable
    {
        return $this->focusedDate()
            ->startOfWeek($this->team->week_start);
    }

    private function monthGridStartsAt(): CarbonImmutable
    {
        return $this->monthStartsAt()
            ->startOfWeek($this->team->week_start);
    }

    private function focusedDate(): CarbonImmutable
    {
        return rescue(
            fn () => CarbonImmutable::parse($this->focusedDate, $this->timezoneName()),
            fn () => CarbonImmutable::now($this->timezoneName()),
            report: false,
        );
    }

    /** @return array<int, array<string, mixed>> */
    private function eventsForRange(CarbonImmutable $startsAt, int $days): array
    {
        $seen = [];

        return $this->feeds
            ->whereIn('id', $this->selectedFeeds)
            ->flatMap(function (CalendarFeed $feed) use ($days, $startsAt) {
                return resolve(FetchCalendarEvents::class)->handle($feed, $days, $startsAt);
            })
            ->sortBy('starts_at')
            ->values()
            ->map(function (array $event) use (&$seen): array {
                $key = $this->eventKey($event);

                // A feed can list the very same event twice; number the repeats so every tap and wire:key stays distinct
                $seen[$key] = ($seen[$key] ?? 0) + 1;

                return [...$event, 'key' => $seen[$key] === 1 ? $key : "{$key}-{$seen[$key]}"];
            })
            ->all();
    }

    private function clearCalendarState(): void
    {
        unset($this->dayEvents, $this->day, $this->dayNowMinutes, $this->dayScrollMinutes, $this->calendarIndex, $this->dayAllDayEvents, $this->dayTimedEvents, $this->weekEvents, $this->weekDays, $this->monthStartsAt, $this->monthEvents, $this->monthDays, $this->failedFeeds);
    }

    private function timezoneName(): string
    {
        return $this->team->timezone;
    }
};
