<?php

declare(strict_types=1);

namespace App\Enums;

enum CalendarEventStyle: string
{
    case Stripe = 'stripe';
    case Tinted = 'tinted';
    case Filled = 'filled';

    public function label(): string
    {
        return match ($this) {
            self::Stripe => __('Stripe'),
            self::Tinted => __('Tinted'),
            self::Filled => __('Filled'),
        };
    }

    /** @param array<string, mixed> $event */
    public function lookFor(array $event): string
    {
        return $this === self::Filled && self::needsAction($event) ? 'outlined' : $this->value;
    }

    /**
     * @param  array<string, mixed>  $event
     * @return array<string, bool>
     */
    public function classesFor(array $event, bool $compact = false): array
    {
        $look = $this->lookFor($event);
        $striped = in_array($look, ['stripe', 'tinted'], true);

        return [
            'border border-zinc-200 bg-white text-zinc-900 shadow-xs [--event-muted:var(--color-zinc-500)] dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100 dark:[--event-muted:var(--color-zinc-400)]' => $look === 'stripe',
            'border border-(--event-color)/25 bg-[color-mix(in_oklab,var(--event-color)_14%,white)] text-zinc-900 [--event-muted:var(--color-zinc-600)] dark:bg-[color-mix(in_oklab,var(--event-color)_30%,var(--color-zinc-950))] dark:text-zinc-100 dark:[--event-muted:var(--color-zinc-300)]' => $look === 'tinted',
            'border border-(--event-color) bg-(--event-color) text-(--event-text) shadow-xs [--event-muted:var(--event-text)]' => $look === 'filled',
            'border-2 border-dashed border-(--event-color) bg-white text-zinc-900 [--event-muted:var(--color-zinc-500)] dark:bg-zinc-950 dark:text-zinc-100 dark:[--event-muted:var(--color-zinc-400)]' => $look === 'outlined',
            'border-l-(--event-color) dark:border-l-(--event-color)' => $striped,
            $compact ? 'border-l-3' : 'border-l-4' => $striped,
            '[border-left-style:dashed]' => $striped && self::needsAction($event),
            'line-through decoration-2 opacity-60' => ($event['response_status'] ?? null) === 'DECLINED',
        ];
    }

    /** @param array<string, mixed> $event */
    public static function cssVariables(array $event): string
    {
        $color = $event['feed_color'] instanceof CalendarColor ? $event['feed_color'] : CalendarColor::tryFrom($event['feed_color']);
        $hex = $color->value ?? $event['feed_color'];
        $text = $color?->textColor() ?? CalendarColor::LightText;

        return "--event-color: {$hex}; --event-text: {$text}";
    }

    /** @param array<string, mixed> $event */
    private static function needsAction(array $event): bool
    {
        return ($event['response_status'] ?? null) === 'NEEDS-ACTION';
    }
}
