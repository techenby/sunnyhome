@use('App\Support\Docs')

<ul class="not-prose my-6 grid gap-3 sm:grid-cols-2">
    @foreach ($set['cards'] as $card)
        @php($page = $card['page'] instanceof Statamic\Fields\Value ? $card['page']->value() : $card['page'])
        @continue(! $page)
        <li>
            <a href="{{ $page->url() }}" class="flex h-full items-start gap-3 rounded-xl border border-zinc-200 p-3.5 hover:border-zinc-300 hover:bg-zinc-50 dark:border-white/10 dark:hover:border-white/20 dark:hover:bg-white/5">
                <span class="grid size-7 shrink-0 place-items-center rounded-lg {{ Docs::COLORS[$page->get('color')] ?? Docs::COLORS['gray'] }}">
                    <flux:icon :icon="$page->get('icon') ?? 'document-text'" variant="micro" class="size-4" />
                </span>
                <span class="min-w-0">
                    <span class="block text-sm font-semibold text-zinc-800 dark:text-white">{{ $page->get('title') }}</span>
                    <span class="block text-[13px]/[18px] text-zinc-500 dark:text-zinc-400">{{ (string) $card['description'] ?: $page->get('description') }}</span>
                </span>
            </a>
        </li>
    @endforeach
</ul>
