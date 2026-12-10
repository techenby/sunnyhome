<x-layouts.marketing :title="__('Your message wasn\'t sent')">
    <x-confirmation :eyebrow="__('Not sent')" :heading="__('Your message wasn\'t sent')" back-href="/roadmap#feedback" :back-label="__('Back to the form')">
        <flux:text size="xl" class="mt-6 text-pretty">
            {{ __('Check that you wrote a message and that the email address is right, then try again. If you\'ve sent a few already, wait an hour, or email me at') }}
            <flux:link :href="'mailto:' . config('sunny.contact_email')">{{ config('sunny.contact_email') }}</flux:link>.
        </flux:text>
    </x-confirmation>
</x-layouts.marketing>
