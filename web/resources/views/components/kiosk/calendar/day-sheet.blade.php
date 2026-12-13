@use('App\Enums\CalendarColor')

@props(['day'])

@php
    $date = $day['date'];
    $name = 'calendar-day-' . $date->toDateString();
    $feedNames = collect($day['events'])->pluck('feed_name')->unique();
    $feedColor = $day['events'][0]['feed_color'];
    $feedColor = $feedColor instanceof CalendarColor ? $feedColor->value : $feedColor;

    $groups = collect($day['events'])->groupBy(function (array $event) use ($date): string {
        if ($event['all_day'] || ! $event['starts_at']->isSameDay($date)) {
            return '';
        }

        return match (true) {
            $event['starts_at']->hour < 12 => __('Morning'),
            $event['starts_at']->hour < 17 => __('Afternoon'),
            default => __('Evening'),
        };
    });
@endphp

<flux:modal.trigger :name="$name">
    <button
        type="button"
        data-day-more
        class="inline-flex w-fit items-center gap-0.5 rounded-full bg-zinc-200/70 px-2 py-0.5 text-xs font-medium text-zinc-700 active:bg-zinc-300 dark:bg-white/10 dark:text-zinc-200 dark:active:bg-white/20"
    >
        {{ __('+:count more', ['count' => count($day['events']) - 2]) }}
        <flux:icon.chevron-right variant="micro" class="size-3.5" />
    </button>
</flux:modal.trigger>

<flux:modal :name="$name" flyout variant="floating" position="left" :closable="false" class="flex w-full max-w-xl flex-col !p-0">
    <div @class([
        'flex shrink-0 items-start justify-between gap-4 px-7 py-6',
        'bg-zinc-50 dark:bg-zinc-900' => ! $day['is_today'],
        'bg-blue-100 dark:bg-blue-900' => $day['is_today'],
    ])>
        <div>
            <div class="text-sm font-medium uppercase text-zinc-500 dark:text-zinc-300">
                {{ $day['is_today'] ? __(':day · Today', ['day' => $date->format('l')]) : $date->format('l') }}
            </div>
            <div class="text-3xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $date->format('F j') }}</div>
            <div class="mt-1 text-zinc-600 dark:text-zinc-300">{{ trans_choice(':count event|:count events', count($day['events'])) }}</div>
        </div>

        <flux:modal.close>
            <button
                type="button"
                class="flex size-14 shrink-0 items-center justify-center rounded-xl border border-zinc-900/10 text-zinc-600 active:bg-zinc-900/5 dark:border-white/15 dark:text-zinc-200 dark:active:bg-white/10"
                aria-label="{{ __('Close') }}"
            >
                <flux:icon.x-mark class="size-7" />
            </button>
        </flux:modal.close>
    </div>

    <div class="min-h-0 flex-1 overflow-y-auto px-5 py-4">
        @foreach ($groups as $heading => $events)
            @if ($heading !== '')
                <div class="px-1 pb-2 pt-4 text-sm font-medium uppercase text-zinc-500 dark:text-zinc-400">{{ $heading }}</div>
            @endif

            <div class="flex flex-col gap-3">
                @foreach ($events as $event)
                    <x-kiosk.calendar.event-surface
                        :$event
                        tappable
                        wire:key="calendar-sheet-event-{{ $event['feed_id'] }}-{{ $event['starts_at']->timestamp }}-{{ str($event['title'])->slug() }}"
                        class="flex min-h-16 items-center gap-4 rounded-lg px-4 py-3"
                    >
                        <div class="w-24 shrink-0 text-sm font-medium leading-snug">
                            @if (! $event['all_day'] && $event['starts_at']->isSameDay($date))
                                <div>{{ $event['starts_at']->format('g:i A') }}</div>
                                @if ($event['ends_at'] && $event['ends_at']->lessThanOrEqualTo($date->startOfDay()->addDay()))
                                    <div class="text-(--event-muted)">{{ __('to :time', ['time' => $event['ends_at']->format('g:i A')]) }}</div>
                                @endif
                            @else
                                {{ $this->eventTimeRange($event, $date) }}
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="truncate text-lg font-semibold">{{ $event['title'] }}</div>
                            @if ($event['location'])
                                <div class="flex items-center gap-1 truncate text-sm text-(--event-muted)">
                                    <flux:icon.map-pin variant="micro" class="shrink-0" />
                                    <span class="truncate">{{ $event['location'] }}</span>
                                </div>
                            @endif
                        </div>

                        <flux:icon.chevron-right class="size-5 shrink-0 text-(--event-muted)" />
                    </x-kiosk.calendar.event-surface>
                @endforeach
            </div>
        @endforeach
    </div>

    <div class="flex shrink-0 items-center justify-between gap-4 border-t border-zinc-200 px-7 py-5 dark:border-zinc-700">
        <div class="flex min-w-0 items-center gap-2 text-zinc-600 dark:text-zinc-300">
            @if ($feedNames->count() === 1)
                <span class="size-2.5 shrink-0 rounded-full" style="background: {{ $feedColor }}"></span>
                <span class="truncate">{{ __('All on :calendar', ['calendar' => $feedNames->first()]) }}</span>
            @endif
        </div>

        <flux:button
            variant="primary"
            icon:trailing="arrow-right"
            class="h-14 px-6 text-lg"
            x-on:click="$flux.modal('{{ $name }}').close(); $wire.openDay('{{ $date->toDateString() }}')"
        >
            {{ __('Open in Day view') }}
        </flux:button>
    </div>
</flux:modal>
