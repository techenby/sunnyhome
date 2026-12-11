@props([
    'code',
    'house' => null,
    'title',
    'message',
    'reported' => false,
    'retry' => false,
    'help' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('layouts.partials.head')
    </head>
    <body class="flex min-h-svh flex-col bg-zinc-50 antialiased dark:bg-zinc-900">
        <header class="flex items-center gap-2.5 px-6 py-4">
            <a href="{{ config('sunny.website_url') ?: route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('icon.svg') }}" alt="" class="size-10 rounded-xl" />
                <span class="text-lg font-semibold text-zinc-800 dark:text-white">SunnyHome</span>
            </a>
        </header>

        <main class="flex flex-1 flex-col items-center justify-center gap-6 px-6 pb-14">
            <section class="flex max-w-xl flex-col items-center text-center">
                @include('errors.houses.' . ($house ?? $code))

                <flux:badge color="yellow" size="sm" class="mb-3.5">{{ __('Error :code', ['code' => $code]) }}</flux:badge>

                <flux:heading level="1" class="mb-3 text-4xl! font-medium! tracking-tight">{{ $title }}</flux:heading>

                <flux:text size="lg" class="max-w-lg">{{ $message }}</flux:text>

                @if ($reported)
                    <div class="mt-5 inline-flex items-center gap-2 rounded-full border border-zinc-200 bg-white py-2 ps-2.5 pe-3.5 text-sm text-zinc-600 shadow-xs dark:border-white/10 dark:bg-zinc-800 dark:text-zinc-300">
                        <span class="grid size-5 place-items-center rounded-full bg-accent/10 text-accent">
                            <flux:icon.check variant="micro" class="size-3.5" />
                        </span>
                        {{ __("We've already been told about it and we're looking into it.") }}
                    </div>
                @endif

                <div class="mt-7 flex flex-wrap justify-center gap-3">
                    <flux:button variant="primary" icon="home" :href="route('home')">{{ __('Back to SunnyHome') }}</flux:button>

                    @if ($retry)
                        <flux:button icon="arrow-path" :href="request()->fullUrl()">{{ __('Try again') }}</flux:button>
                    @endif
                </div>
            </section>

            @if ($help && config('sunny.website_url'))
                <flux:card class="flex w-full max-w-[600px] items-start gap-4 px-6 py-5">
                    <div class="grid size-10 shrink-0 place-items-center rounded-xl border border-zinc-200 bg-zinc-50 text-accent dark:border-white/10 dark:bg-zinc-900">
                        <flux:icon.lifebuoy variant="mini" />
                    </div>

                    <div>
                        <flux:heading>{{ __('Still stuck?') }}</flux:heading>
                        <flux:text class="mt-0.5">{{ $help }}</flux:text>

                        <div class="mt-2.5 flex flex-wrap gap-x-5 gap-y-1 text-sm font-medium">
                            <flux:link :href="config('sunny.feedback_url')" class="inline-flex items-center gap-1.5">
                                <flux:icon.chat-bubble-left-right variant="micro" />{{ __('Send feedback') }}
                            </flux:link>
                            <flux:link :href="'mailto:' . config('sunny.feedback_email')" class="inline-flex items-center gap-1.5">
                                <flux:icon.envelope variant="micro" />{{ config('sunny.feedback_email') }}
                            </flux:link>
                        </div>
                    </div>
                </flux:card>
            @endif
        </main>
    </body>
</html>
