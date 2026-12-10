<footer class="border-t border-zinc-950/5 dark:border-white/10">
    @if ($newsletter ?? true)
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="flex items-center justify-between gap-6 border-b border-zinc-950/5 py-8 max-md:flex-col max-md:items-start dark:border-white/10">
                <div>
                    <flux:heading level="2">{{ __('Stay in the loop') }}</flux:heading>
                    <flux:text class="mt-1">{{ __('One short email a month about what’s new. Unsubscribe any time.') }}</flux:text>
                </div>

                <x-newsletter-form />
            </div>
        </div>
    @endif

    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-8 max-md:flex-col lg:px-8">
        <div class="flex items-center gap-2">
            <img src="{{ asset('icon.svg') }}" alt="" class="size-6 rounded-md" />
            <span class="font-semibold">SunnyHome</span>
        </div>

        <nav aria-label="{{ __('Footer') }}" class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-zinc-600 dark:text-zinc-400">
            <a href="/roadmap" class="hover:text-zinc-950 dark:hover:text-white">{{ __('Roadmap') }}</a>
            <a href="/privacy" class="hover:text-zinc-950 dark:hover:text-white">{{ __('Privacy') }}</a>
            <a href="/terms" class="hover:text-zinc-950 dark:hover:text-white">{{ __('Terms') }}</a>
            <a href="/delete-account" class="hover:text-zinc-950 dark:hover:text-white">{{ __('Delete account') }}</a>
            <a href="/costs" class="hover:text-zinc-950 dark:hover:text-white">{{ __('Costs') }}</a>
            <a href="{{ config('sunny.sponsor_url') }}" class="hover:text-zinc-950 dark:hover:text-white">{{ __('Sponsor') }}</a>
            <a href="{{ config('sunny.github_url') }}" class="hover:text-zinc-950 dark:hover:text-white">{{ __('GitHub') }}</a>
            <a href="{{ config('sunny.github_url') }}/blob/main/LICENSE.md" class="hover:text-zinc-950 dark:hover:text-white">{{ __('MIT License') }}</a>
        </nav>

        <p class="text-sm text-zinc-600 dark:text-zinc-400">&copy; {{ date('Y') }} TechEnby</p>
    </div>
</footer>
