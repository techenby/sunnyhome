@use('App\Support\CalendarEventSurface')

@props(['event', 'eventStyle' => null, 'compact' => false, 'tappable' => false])

@php
    $eventStyle ??= $this->team->calendar_event_style;
@endphp

<div
    data-event-style="{{ CalendarEventSurface::look($event, $eventStyle) }}"
    @if ($tappable)
        data-event-key="{{ CalendarEventSurface::key($event) }}"
        role="button"
        tabindex="0"
    @endif
    {{ $attributes->class([
        'cursor-pointer select-none active:opacity-75' => $tappable,
        ...CalendarEventSurface::classes($event, $eventStyle, $compact),
    ])->merge(['style' => CalendarEventSurface::style($event)]) }}
>
    {{ $slot }}
</div>
