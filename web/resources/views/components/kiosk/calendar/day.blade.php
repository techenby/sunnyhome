<div class="flex min-h-0 md:divide-x divide-zinc-100 dark:divide-zinc-700">
    <div class="flex min-h-0 flex-1 flex-col overflow-hidden">
        <div
            wire:key="calendar-day-{{ $this->day['date']->toDateString() }}"
            @class([
                'border-b px-3 py-2 border-zinc-100 dark:border-zinc-700',
                'bg-zinc-50 dark:bg-zinc-800' => ! $this->day['is_today'],
                'bg-blue-100 dark:bg-blue-900' => $this->day['is_today'],
            ])
        >
            <div class="text-sm font-medium uppercase text-zinc-500 dark:text-zinc-400">{{ $this->day['date']->format('l') }}</div>
            <div class="text-3xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $this->day['date']->format('F j') }}</div>
        </div>

        @if (count($this->dayAllDayEvents) > 0)
            <div class="grid grid-cols-[4rem_1fr] border-b border-zinc-100 dark:border-zinc-700">
                <div class="border-r border-zinc-100 px-3 py-3 text-right text-xs font-medium uppercase text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                    {{ __('All day') }}
                </div>

                <div class="grid gap-2 p-3 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($this->dayAllDayEvents as $event)
                        <x-kiosk.calendar.event :$event :date="$this->day['date']" />
                    @endforeach
                </div>
            </div>
        @endif

        <div
            wire:key="calendar-day-scroll-{{ $this->day['date']->toDateString() }}"
            class="min-h-0 flex-1 overflow-y-auto"
            x-init="$nextTick(() => $el.scrollTop = $el.scrollHeight * {{ $this->dayScrollMinutes }} / 1440)"
        >
            <div class="relative grid min-h-[120rem] grid-cols-[4rem_1fr]">
                @foreach (range(0, 23) as $hour)
                    <div
                        wire:key="calendar-day-hour-label-{{ $hour }}"
                        class="h-20 border-r border-zinc-100 px-3 pt-2 text-right text-xs font-medium text-zinc-500 dark:border-zinc-700 dark:text-zinc-400"
                    >
                        {{ Carbon\CarbonImmutable::createFromTime($hour)->format('g A') }}
                    </div>

                    <div
                        wire:key="calendar-day-hour-row-{{ $hour }}"
                        class="h-20 border-b border-zinc-100 dark:border-zinc-800"
                    ></div>
                @endforeach

                @if ($this->dayNowMinutes !== null)
                    <div
                        data-now-line
                        class="pointer-events-none absolute inset-x-0 z-10 flex -translate-y-1/2 items-center"
                        style="top: {{ $this->dayNowMinutes / 14.4 }}%"
                        x-data="{
                            timezone: @js($this->team->timezone),
                            date: @js($this->day['date']->toDateString()),
                            minutes: {{ $this->dayNowMinutes }},
                            rolledOverTo: null,
                            timer: null,
                            init() {
                                this.timer = setInterval(() => this.tick(), 15000);
                            },
                            destroy() {
                                clearInterval(this.timer);
                            },
                            tick() {
                                const parts = Object.fromEntries(new Intl.DateTimeFormat('en-US', {
                                    timeZone: this.timezone,
                                    year: 'numeric',
                                    month: '2-digit',
                                    day: '2-digit',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    hourCycle: 'h23',
                                }).formatToParts(new Date()).map((part) => [part.type, part.value]));
                                const today = `${parts.year}-${parts.month}-${parts.day}`;

                                if (today > this.date) {
                                    if (this.rolledOverTo !== today) {
                                        this.rolledOverTo = today;
                                        this.$wire.current();
                                    }

                                    return;
                                }

                                this.minutes = Number(parts.hour) * 60 + Number(parts.minute);
                            },
                            get label() {
                                const hour = Math.floor(this.minutes / 60);
                                const minute = String(this.minutes % 60).padStart(2, '0');

                                return `${hour % 12 || 12}:${minute} ${hour < 12 ? 'AM' : 'PM'}`;
                            },
                        }"
                        x-bind:style="`top: ${minutes / 14.4}%`"
                    >
                        <div class="flex w-16 shrink-0 justify-end pe-1">
                            <span class="whitespace-nowrap rounded-md bg-accent px-1 py-0.5 text-[0.6875rem] font-semibold leading-none text-accent-foreground" x-text="label">
                                {{ now($this->team->timezone)->format('g:i A') }}
                            </span>
                        </div>
                        <div class="-ms-1 size-2.5 shrink-0 rounded-full bg-accent"></div>
                        <div class="h-0.5 flex-1 bg-accent"></div>
                    </div>
                @endif

                <div class="pointer-events-none absolute inset-y-0 left-16 right-3">
                    @foreach ($this->dayTimedEvents as $event)
                        <x-kiosk.calendar.event-surface
                            :$event
                            tappable
                            wire:key="calendar-timed-event-{{ $event['feed_id'] }}-{{ $event['starts_at']->timestamp }}-{{ str($event['title'])->slug() }}"
                            class="pointer-events-auto absolute overflow-hidden rounded-md p-2 text-sm"
                            style="top: {{ $event['timeline_top'] }}%; height: {{ $event['timeline_height'] }}%; left: {{ $event['timeline_left'] }}%; width: calc({{ $event['timeline_width'] }}% - 0.25rem); min-height: 2.5rem"
                        >
                            <div class="mb-1 flex items-center gap-1.5 text-xs font-medium text-(--event-muted)">
                                {{ $this->eventTimeRange($event, $this->day['date']) }}
                            </div>

                            <div class="truncate font-medium leading-snug">{{ $event['title'] }}</div>

                            @if ($event['location'])
                                <div class="mt-1 truncate text-xs text-(--event-muted)">{{ $event['location'] }}</div>
                            @endif
                        </x-kiosk.calendar.event-surface>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="hidden shrink-0 md:block">
        <flux:calendar
            static
            :value="$this->day['date']->toDateString()"
            size="xs"
            :navigation="false"
        />
    </div>
</div>
