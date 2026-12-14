@use('App\Enums\CalendarEventStyle')

@props(['event', 'eventStyle' => null, 'compact' => false, 'tappable' => false])

@php
    $eventStyle ??= $this->team->calendar_event_style;
@endphp

<div
    data-event-style="{{ $eventStyle->lookFor($event) }}"
    @if ($tappable)
        data-event-key="{{ $this->eventKey($event) }}"
        role="button"
        tabindex="0"
    @endif
    {{ $attributes->class([
        'cursor-pointer select-none active:opacity-75' => $tappable,
        ...$eventStyle->classesFor($event, $compact),
    ])->merge(['style' => CalendarEventStyle::cssVariables($event)]) }}
>
    {{ $slot }}
</div>
