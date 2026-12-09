@use('App\Support\Docs')
@use('Statamic\Facades\Entry')

@php
    $entry = Entry::find($id);
    $article = Docs::article($entry->augmentedValue('content')->value() ?? []);
    $crumbs = Docs::breadcrumbs($entry);
    $neighbours = Docs::neighbours($entry);
    $isHome = $crumbs === [];
@endphp

<x-layouts.docs :title="$isHome ? __('Docs') : $entry->get('title')" :description="$entry->get('description')" :current="$entry->id()">
    <section class="border-b border-zinc-200 bg-zinc-50 px-6 pt-8 pb-9 lg:px-12 dark:border-white/10 dark:bg-zinc-950/40">
        @if ($crumbs)
            <nav aria-label="{{ __('Breadcrumbs') }}" class="flex flex-wrap items-center gap-1.5 text-sm text-zinc-500 dark:text-zinc-400">
                @foreach ($crumbs as $crumb)
                    @if ($crumb['url'])
                        <a href="{{ $crumb['url'] }}" class="text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white">{{ $crumb['label'] }}</a>
                    @else
                        <span>{{ $crumb['label'] }}</span>
                    @endif
                    <flux:icon.chevron-right variant="micro" class="size-3" />
                @endforeach
                <span>{{ App\Support\Docs::navTitle($entry) }}</span>
            </nav>
        @endif

        <div @class(['max-w-2xl', 'mt-7' => $crumbs])>
            <div class="flex items-center gap-3.5">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl {{ Docs::COLORS[$entry->get('color')] ?? Docs::COLORS['gray'] }}">
                    <flux:icon :icon="$entry->get('icon') ?? 'document-text'" class="size-6.5" />
                </span>
                <h1 class="text-3xl font-medium tracking-tight text-zinc-800 sm:text-4xl dark:text-white">{{ $entry->get('title') }}</h1>
            </div>

            <p class="mt-4 text-lg/7 text-pretty">{{ $entry->get('description') }}</p>

            @if ($platforms = $entry->get('platforms'))
                <ul class="mt-6 flex flex-wrap items-center gap-2" aria-label="{{ __('Works on') }}">
                    @foreach ($platforms as $platform)
                        <li class="inline-flex h-7 items-center gap-1.5 rounded-full border border-zinc-200 bg-white px-2.5 text-xs font-medium text-zinc-700 dark:border-white/10 dark:bg-white/5 dark:text-zinc-200">
                            <flux:icon :icon="Docs::PLATFORMS[$platform]['icon']" variant="micro" class="size-3.5 text-accent-content" />
                            {{ Docs::PLATFORMS[$platform]['label'] }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <div class="flex gap-12 px-6 pt-8 lg:px-12">
        <article class="w-full max-w-2xl min-w-0" data-pagefind-body data-pagefind-meta="title:{{ $entry->get('title') }}">
            <div class="docs-prose">
                @foreach ($article['blocks'] as $block)
                    @if ($block['type'] === 'text')
                        {!! $block['text'] !!}
                    @else
                        @include('docs.sets.' . $block['type'], ['set' => $block])
                    @endif
                @endforeach
            </div>

            @unless ($isHome)
                <footer class="mt-14" data-pagefind-ignore>
                    @if ($next = $neighbours['next'])
                        <a href="{{ $next['url'] }}" class="group flex items-center gap-5 rounded-3xl bg-zinc-900 px-7 py-6 text-zinc-50 dark:bg-white/5 dark:ring-1 dark:ring-white/10">
                            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-white/10 text-amber-200">
                                <flux:icon :icon="$next['icon'] ?? 'document-text'" class="size-6" />
                            </span>
                            <span class="min-w-0">
                                <span class="block text-xs font-medium text-zinc-400">{{ __('Up next') }}</span>
                                <span class="block text-2xl font-medium tracking-tight">{{ $next['title'] }}</span>
                                <span class="mt-0.5 line-clamp-2 block text-sm text-zinc-300">{{ $next['description'] }}</span>
                            </span>
                            <span class="ms-auto grid size-11 shrink-0 place-items-center rounded-full bg-accent text-accent-foreground transition group-hover:translate-x-0.5">
                                <flux:icon.arrow-right variant="mini" />
                            </span>
                        </a>
                    @endif

                    <div class="mt-4 flex flex-wrap justify-between gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                        @if ($previous = $neighbours['previous'])
                            <a href="{{ $previous['url'] }}" class="flex items-center gap-1.5 hover:text-zinc-800 dark:hover:text-white">
                                <flux:icon.arrow-left variant="micro" />
                                {{ __('Back to :title', ['title' => $previous['title']]) }}
                            </a>
                        @endif
                        <span class="ms-auto">{{ __(':position of :total in the guide', ['position' => $neighbours['position'], 'total' => $neighbours['total']]) }}</span>
                    </div>
                </footer>
            @endunless
        </article>

        @if (count($article['headings']) > 1)
            <aside class="w-60 shrink-0 max-xl:hidden" aria-label="{{ __('On this page') }}">
                <div class="sticky top-22">
                    <p class="mb-2.5 text-xs font-medium text-zinc-500 dark:text-zinc-400">{{ __('On this page') }}</p>
                    <nav
                        x-data="{ current: null }"
                        x-init="
                            const headings = [...document.querySelectorAll('.docs-prose h2[id], .docs-prose h3[id]')];
                            const update = () => {
                                const atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2;
                                const passed = headings.filter((heading) => heading.getBoundingClientRect().top < window.innerHeight * 0.3);
                                current = (atBottom ? headings.at(-1) : passed.at(-1))?.id ?? null;
                            };
                            update();
                            window.addEventListener('scroll', update, { passive: true });
                        "
                        class="flex flex-col"
                    >
                        @foreach ($article['headings'] as $heading)
                            <a
                                href="#{{ $heading['id'] }}"
                                x-bind:aria-current="current === @js($heading['id']) ? 'location' : null"
                                x-bind:class="current === @js($heading['id']) ? 'border-accent font-semibold text-zinc-800 dark:text-white' : 'border-zinc-200 text-zinc-500 hover:text-zinc-800 dark:border-white/10 dark:text-zinc-400 dark:hover:text-white'"
                                @class([
                                    'border-s-2 border-zinc-200 py-1.5 text-sm text-zinc-500 dark:border-white/10 dark:text-zinc-400',
                                    'ps-3.5' => $heading['level'] === 2,
                                    'ps-6.5' => $heading['level'] === 3,
                                ])
                            >{{ $heading['text'] }}</a>
                        @endforeach
                    </nav>
                </div>
            </aside>
        @endif
    </div>
</x-layouts.docs>
