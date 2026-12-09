<x-layouts.marketing :title="__('Your message wasn\'t sent')">
    <section class="py-24 sm:py-32">
        <div class="mx-auto max-w-2xl px-6 text-center lg:px-8">
            <flux:text class="font-semibold text-accent-content">{{ __('Not sent') }}</flux:text>
            <h1 class="mt-4 text-4xl font-medium tracking-tight text-balance text-zinc-950 sm:text-5xl dark:text-white">{{ __('Your message wasn\'t sent') }}</h1>
            <flux:text size="xl" class="mt-6 text-pretty">
                {{ __('Check that you wrote a message and that the email address is right, then try again. If you\'ve sent a few already, wait an hour, or email me at') }}
                <flux:link :href="'mailto:' . config('sunny.contact_email')">{{ config('sunny.contact_email') }}</flux:link>.
            </flux:text>
            <flux:button href="/roadmap#feedback" icon="arrow-left" class="mt-10">{{ __('Back to the form') }}</flux:button>
        </div>
    </section>
</x-layouts.marketing>
