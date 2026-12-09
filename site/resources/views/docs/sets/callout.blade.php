@php
    $kinds = [
        'note' => ['label' => __('Good to know'), 'icon' => 'light-bulb', 'classes' => 'border-zinc-200 bg-zinc-50 dark:border-white/10 dark:bg-white/5', 'icon_classes' => 'text-accent-content'],
        'tip' => ['label' => __('Tip'), 'icon' => 'sparkles', 'classes' => 'border-zinc-200 bg-zinc-50 dark:border-white/10 dark:bg-white/5', 'icon_classes' => 'text-accent-content'],
        'important' => ['label' => __('Important'), 'icon' => 'information-circle', 'classes' => 'border-blue-200 bg-blue-50 dark:border-blue-400/20 dark:bg-blue-400/10', 'icon_classes' => 'text-blue-700 dark:text-blue-300'],
        'warning' => ['label' => __('Warning'), 'icon' => 'exclamation-triangle', 'classes' => 'border-amber-200 bg-amber-50 dark:border-amber-400/20 dark:bg-amber-400/10', 'icon_classes' => 'text-amber-700 dark:text-amber-300'],
        'danger' => ['label' => __('Careful'), 'icon' => 'exclamation-circle', 'classes' => 'border-red-200 bg-red-50 dark:border-red-400/20 dark:bg-red-400/10', 'icon_classes' => 'text-red-700 dark:text-red-300'],
    ];
    $kind = $kinds[(string) $set['kind']] ?? $kinds['note'];
@endphp

<aside class="not-prose my-6 flex gap-3 rounded-2xl border px-5 py-4 text-sm/[22px] {{ $kind['classes'] }}">
    <flux:icon :icon="$kind['icon']" class="mt-0.5 size-5 shrink-0 {{ $kind['icon_classes'] }}" />
    <div class="docs-callout min-w-0">
        <p class="font-semibold text-zinc-800 dark:text-white">{{ $kind['label'] }}</p>
        {!! $set['text'] !!}
    </div>
</aside>
