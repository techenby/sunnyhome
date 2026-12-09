@use('App\Support\SunnyApp')

@props(['id' => 'newsletter'])

<form method="POST" action="{{ SunnyApp::url('newsletter') }}" {{ $attributes->class('flex w-full gap-2 sm:max-w-sm') }}>
    <label for="{{ $id }}-email" class="sr-only">{{ __('Email address') }}</label>
    <flux:input id="{{ $id }}-email" type="email" name="email" required autocomplete="email" placeholder="you@example.com" />

    <div aria-hidden="true" class="absolute -left-[9999px]">
        <label for="{{ $id }}-website">{{ __('Leave this empty') }}</label>
        <input id="{{ $id }}-website" type="text" name="website" tabindex="-1" autocomplete="off" />
    </div>

    <flux:button type="submit" variant="primary" class="shrink-0">{{ __('Get updates') }}</flux:button>
</form>
