@use('App\Support\Docs')
@use('App\Support\SunnyApp')

@props(['title' => null, 'description' => null, 'current' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark antialiased">
    <head>
        @include('partials.head', ['title' => $title, 'description' => $description])
    </head>
    <body class="min-h-dvh bg-white text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
        <a href="#content" class="sr-only z-50 rounded-lg bg-white text-sm font-medium text-zinc-800 shadow-lg ring-1 ring-zinc-200 focus:not-sr-only focus:fixed focus:start-4 focus:top-3 focus:px-3 focus:py-2 dark:ring-white/10 dark:bg-zinc-800 dark:text-white">{{ __('Skip to content') }}</a>

        <flux:header sticky class="h-16 gap-4 border-b border-zinc-200 bg-white px-4! lg:px-5! dark:border-white/10 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <a href="{{ Docs::root()?->url() }}" class="flex shrink-0 items-center gap-2.5 font-semibold text-zinc-800 lg:w-57 dark:text-white">
                <img src="{{ asset('icon.svg') }}" alt="" class="size-8" />
                SunnyHome
                <span class="border-s border-zinc-200 ps-2.5 font-medium text-zinc-500 dark:border-white/10 dark:text-zinc-400">{{ __('Docs') }}</span>
            </a>

            <flux:modal.trigger name="docs-search" shortcut="cmd.k" class="max-sm:hidden">
                <button type="button" class="flex h-10 w-full max-w-md items-center gap-2.5 rounded-xl border border-zinc-200 ps-3 pe-2 text-sm text-zinc-500 shadow-xs dark:text-zinc-400 hover:border-zinc-300 dark:border-white/10 dark:hover:border-white/20">
                    <flux:icon.magnifying-glass variant="mini" class="size-4.5" />
                    <span class="flex-1 truncate text-start">{{ __('Search the docs') }}</span>
                    <kbd class="rounded-md border border-zinc-200 bg-zinc-50 px-1.5 py-0.5 font-sans text-xs font-medium text-zinc-500 dark:border-white/10 dark:bg-white/5 dark:text-zinc-400">⌘K</kbd>
                </button>
            </flux:modal.trigger>

            <flux:spacer />

            <nav aria-label="{{ __('Site') }}" class="flex items-center gap-1 text-sm font-medium whitespace-nowrap max-xl:hidden">
                <a href="{{ config('sunny.github_url') }}/blob/main/docs/README.md" class="rounded-lg px-2.5 py-1.5 hover:bg-zinc-100 hover:text-zinc-800 dark:hover:bg-white/10 dark:hover:text-white">{{ __('For developers') }}</a>
                <a href="{{ config('sunny.suggest_url') }}" class="flex items-center gap-1 rounded-lg px-2.5 py-1.5 hover:bg-zinc-100 hover:text-zinc-800 dark:hover:bg-white/10 dark:hover:text-white">
                    {{ __('Suggest a feature') }} <flux:icon.arrow-up-right variant="micro" class="text-zinc-400" />
                </a>
                <a href="{{ config('sunny.github_url') }}" class="flex items-center gap-1 rounded-lg px-2.5 py-1.5 hover:bg-zinc-100 hover:text-zinc-800 dark:hover:bg-white/10 dark:hover:text-white">
                    {{ __('GitHub') }} <flux:icon.arrow-up-right variant="micro" class="text-zinc-400" />
                </a>
            </nav>

            <flux:modal.trigger name="docs-search" class="sm:hidden">
                <flux:button variant="ghost" icon="magnifying-glass" :aria-label="__('Search the docs')" />
            </flux:modal.trigger>

            <flux:button :href="SunnyApp::url()" variant="primary" size="sm" icon:trailing="arrow-right" class="max-sm:hidden">
                {{ __('Open SunnyHome') }}
            </flux:button>
        </flux:header>

        <flux:sidebar sticky collapsible="mobile" class="w-66! border-e border-zinc-200 bg-zinc-50 px-4! py-5! dark:border-white/10 dark:bg-zinc-950/40">
            <flux:sidebar.header class="lg:hidden">
                <span class="font-semibold text-zinc-800 dark:text-white">{{ __('Docs') }}</span>
                <flux:sidebar.collapse />
            </flux:sidebar.header>

            <nav aria-label="{{ __('Guides') }}" class="flex flex-col gap-5">
                @foreach (Docs::nav() as $group)
                    <div>
                        @if ($group['label'])
                            <p class="px-2 pb-1.5 text-xs font-medium text-zinc-500 dark:text-zinc-400">{{ $group['label'] }}</p>
                        @endif

                        <ul class="flex flex-col gap-0.5">
                            @foreach ($group['items'] as $item)
                                <li>
                                    <a
                                        href="{{ $item['url'] }}"
                                        @class([
                                            'flex h-9 items-center gap-2.5 rounded-xl border px-2 text-sm',
                                            'border-zinc-200 bg-white font-semibold text-zinc-800 shadow-xs dark:border-white/10 dark:bg-white/10 dark:text-white' => $item['id'] === $current,
                                            'border-transparent hover:text-zinc-800 dark:hover:text-white' => $item['id'] !== $current,
                                        ])
                                        @if ($item['id'] === $current) aria-current="page" @endif
                                    >
                                        <span class="grid size-6 shrink-0 place-items-center rounded-md {{ $item['color'] }}">
                                            <flux:icon :icon="$item['icon'] ?? 'document-text'" variant="micro" class="size-3.5" />
                                        </span>
                                        {{ $item['title'] }}
                                    </a>

                                    @if ($item['children'])
                                        <ul class="ms-5 mt-0.5 mb-1 border-s border-zinc-200 ps-3.5 dark:border-white/10">
                                            @foreach ($item['children'] as $child)
                                                <li>
                                                    <a
                                                        href="{{ $child['url'] }}"
                                                        @class([
                                                            'block px-2 py-1.5 text-sm',
                                                            'font-semibold text-zinc-800 dark:text-white' => $child['id'] === $current,
                                                            'text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white' => $child['id'] !== $current,
                                                        ])
                                                        @if ($child['id'] === $current) aria-current="page" @endif
                                                    >{{ $child['title'] }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <flux:button :href="SunnyApp::url()" variant="primary" size="sm" icon:trailing="arrow-right" class="mt-6 sm:hidden">
                {{ __('Open SunnyHome') }}
            </flux:button>
        </flux:sidebar>

        <flux:main class="p-0!">
            <main id="content" tabindex="-1" class="focus:outline-none">
                {{ $slot }}
            </main>

            <footer class="mt-16 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-zinc-200 px-6 py-6 text-sm text-zinc-500 lg:px-12 dark:border-white/10 dark:text-zinc-400">
                <span>{{ __('SunnyHome, your household organized. Free and open source.') }}</span>
                <nav aria-label="{{ __('Footer') }}" class="flex flex-wrap gap-5 sm:ms-auto">
                    <a href="/privacy" class="hover:text-zinc-800 dark:hover:text-white">{{ __('Privacy') }}</a>
                    <a href="/terms" class="hover:text-zinc-800 dark:hover:text-white">{{ __('Terms') }}</a>
                    <a href="/costs" class="hover:text-zinc-800 dark:hover:text-white">{{ __('What it costs') }}</a>
                    <a href="{{ config('sunny.github_url') }}" class="hover:text-zinc-800 dark:hover:text-white">{{ __('GitHub') }}</a>
                </nav>
            </footer>
        </flux:main>

        <flux:modal name="docs-search" :closable="false" class="w-full max-w-2xl">
            <flux:heading size="lg" class="sr-only">{{ __('Search the docs') }}</flux:heading>
            <div id="docs-search" data-unavailable="{{ __('Search works on the published site, after the pages are generated.') }}" class="docs-search min-h-24 text-sm"></div>
        </flux:modal>

        @livewireScripts
        @fluxScripts
    </body>
</html>
