@php($calendarIndex = json_encode($this->calendarIndex, JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR))

<div
    class="flex h-full flex-col overflow-hidden"
    x-on:kiosk-refresh.window="$wire.$refresh()"
    x-data="{
        indexObserver: null,
        init() {
            const index = this.$el.querySelector('[data-calendar-index]');
            let version = index.dataset.calendarVersion;

            // Whatever changed the index (a refresh, a new day, a filter), open dialogs follow it
            this.indexObserver = new MutationObserver(() => {
                if (index.dataset.calendarVersion === version) return;

                version = index.dataset.calendarVersion;
                this.$dispatch('kiosk-calendar-refreshed');
            });
            this.indexObserver.observe(index, { attributes: true, attributeFilter: ['data-calendar-version'] });
        },
        destroy() {
            this.indexObserver?.disconnect();
        },
        {{-- Parsed once per version and kept off Alpine's reactive state, however often it's read --}}
        calendarIndex() {
            const index = document.querySelector('[data-calendar-index]');

            if (index._parsed?.version !== index.dataset.calendarVersion) {
                index._parsed = { version: index.dataset.calendarVersion, value: JSON.parse(index.dataset.calendarIndex) };
            }

            return index._parsed.value;
        },
        calendarEvent(key) {
            const index = this.calendarIndex();
            const event = index.events[key];

            if (! event) return null;

            return { ...event, ...index.looks[event.look], ...index.feeds[event.feed], key, description: event.notes === null ? null : index.notes[event.notes] };
        },
        tap(event) {
            const target = event.target.closest('[data-event-key], [data-day]');

            if (! target) return;

            event.preventDefault();

            target.dataset.day
                ? this.$dispatch('kiosk-calendar-day', target.dataset.day)
                : this.$dispatch('kiosk-calendar-event', target.dataset.eventKey);
        },
    }"
    x-on:click="tap($event)"
    x-on:keydown.enter="tap($event)"
    x-on:keydown.space="tap($event)"
>
    <div hidden data-calendar-index="{{ $calendarIndex }}" data-calendar-version="{{ md5($calendarIndex) }}"></div>

    <div class="flex shrink-0 flex-col gap-3 border-b border-zinc-200 px-5 py-4 dark:border-zinc-700 sm:flex-row sm:items-center sm:justify-between">
        <x-ui.clock :timezone="$this->team->timezone"/>

        <div class="flex items-center gap-2">
            @if ($this->failedFeeds->isNotEmpty())
            <flux:dropdown>
                <flux:button icon="exclamation-triangle" variant="primary" color="yellow"/>

                <flux:popover>
                    <flux:heading>
                        {{ __("Couldn't update :feeds.", ['feeds' => $this->failedFeeds->pluck('name')->join(', ', __(' and '))]) }}
                    </flux:heading>
                    <flux:text>
                        {{ __('Open SunnyHome on your phone or computer and go to Kiosk → Calendar to fix it.') }}
                    </flux:text>
                </flux:popover>
            </flux:dropdown>
            @endif
            <flux:dropdown>
                <flux:button icon="funnel" icon:variant="outline" />
                <flux:menu keep-open>
                    <flux:menu.checkbox.group wire:model.live="selectedFeeds">
                        @foreach ($this->feeds as $feed)
                            <flux:menu.checkbox :value="$feed->id">
                                <span class="size-2 rounded-full mr-2" style="background: {{ $feed->color }}"></span>
                                {{ $feed->name }}
                            </flux:menu.checkbox>
                        @endforeach
                    </flux:menu.checkbox.group>
                </flux:menu>
            </flux:dropdown>

            <flux:radio.group wire:model.live="format" variant="segmented">
                <flux:radio value="day" label="Day" />
                <flux:radio value="week" label="Week" />
                <flux:radio value="month" label="Month" />
            </flux:radio.group>

            <flux:button.group>
                <flux:button icon="chevron-left" wire:click="previous" />
                <flux:button wire:click="current">{{ __('Today') }}</flux:button>
                <flux:button icon="chevron-right" wire:click="next" />
            </flux:button.group>
        </div>
    </div>

    @if ($format === '')
        <div class="flex-1" x-init="$wire.pickAutomaticView(window.matchMedia('(min-width: 80rem)').matches)"></div>
    @else
        <x-dynamic-component :component="'kiosk.calendar.' . $format" />
    @endif

    <x-kiosk.calendar.day-sheet />
    <x-kiosk.calendar.event-details />
</div>
