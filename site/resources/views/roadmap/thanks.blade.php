<x-layouts.marketing :title="__('Thanks for telling me')">
    <x-confirmation :eyebrow="__('Message sent')" :heading="__('Thanks for telling me')" back-href="/roadmap" :back-label="__('Back to the roadmap')">
        <flux:text size="xl" class="mt-6 text-pretty">{{ __('I read every message myself. If you left your email, I\'ll reply there.') }}</flux:text>
    </x-confirmation>
</x-layouts.marketing>
