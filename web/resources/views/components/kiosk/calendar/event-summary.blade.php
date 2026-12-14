@props(['event', 'date', 'truncate' => false])

@php
    $defaults = [
        'class' => 'rounded-md p-2 text-sm',
        'wire:key' => 'calendar-event-' . $event['feed_id'] . '-' . $event['starts_at']->timestamp . '-' . str($event['title'])->slug(),
    ];
@endphp

<x-kiosk.calendar.event-block
    :$event
    tappable
    {{ $attributes->merge($defaults) }}
>
    <div class="mb-1 flex items-center gap-1.5 text-xs font-medium text-(--event-muted)">
        {{ $this->eventTimeRange($event, $date) }}
    </div>

    <div @class(['font-medium leading-snug', 'truncate' => $truncate, 'wrap-break-word' => ! $truncate])>{{ $event['title'] }}</div>

    @if ($event['location'])
        <div class="mt-1 truncate text-xs text-(--event-muted)">{{ $event['location'] }}</div>
    @endif
</x-kiosk.calendar.event-block>
