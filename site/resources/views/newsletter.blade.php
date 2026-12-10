<x-layouts.guest :title="(string) $title" :description="(string) $description">
    <div class="mx-auto max-w-2xl">
        <flux:heading level="1" size="xl">{{ $title }}</flux:heading>

        <flux:text class="mt-4 text-base">{{ $text }}</flux:text>

        @if ($retry)
            <x-newsletter-form id="newsletter-retry" class="mt-8" />
        @endif

        <flux:link href="/" class="mt-8 inline-block">{{ __('Back to SunnyHome') }}</flux:link>
    </div>
</x-layouts.guest>
