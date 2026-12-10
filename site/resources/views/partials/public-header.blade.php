@use('App\Support\SunnyApp')

<header class="px-6 py-4 lg:px-8">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6">
        <a href="/" class="me-4 flex h-10 items-center gap-2 font-semibold text-zinc-800 dark:text-zinc-100">
            <img src="{{ asset('icon.svg') }}" alt="" class="size-6 rounded-sm" />
            SunnyHome
        </a>

        <nav class="flex items-center gap-8 text-sm font-medium text-zinc-600 max-md:hidden dark:text-zinc-400">
            <a href="/#features" class="hover:text-zinc-950 dark:hover:text-white">{{ __('Features') }}</a>
            <a href="/#kiosk" class="hover:text-zinc-950 dark:hover:text-white">{{ __('Kiosk') }}</a>
            <a href="/#mobile" class="hover:text-zinc-950 dark:hover:text-white">{{ __('Mobile') }}</a>
            <a href="/#assistant" class="hover:text-zinc-950 dark:hover:text-white">{{ __('AI assistant') }}</a>
        </nav>

        <div class="flex items-center gap-2">
            <flux:button :href="SunnyApp::url('login')" variant="ghost" size="sm">{{ __('Log in') }}</flux:button>
            <flux:button :href="SunnyApp::url('register')" size="sm">{{ __('Get started') }}</flux:button>
        </div>
    </div>
</header>
