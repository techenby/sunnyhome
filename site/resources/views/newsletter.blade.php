<x-layouts.marketing :title="(string) $title" :description="(string) $description" :newsletter="false">
    <x-confirmation :eyebrow="__('Newsletter')" :heading="(string) $title" back-href="/" :back-label="__('Back to SunnyHome')">
        <flux:text size="xl" class="mt-6 text-pretty">{{ $text }}</flux:text>

        @if ($retry)
            <x-newsletter-form id="newsletter-retry" class="mx-auto mt-10 text-start" />
        @endif
    </x-confirmation>
</x-layouts.marketing>
