<x-layouts.marketing :title="__('Thanks for telling me')">
    <section class="py-24 sm:py-32">
        <div class="mx-auto max-w-2xl px-6 text-center lg:px-8">
            <flux:text class="font-semibold text-accent-content">{{ __('Message sent') }}</flux:text>
            <h1 class="mt-4 text-4xl font-medium tracking-tight text-balance text-zinc-950 sm:text-5xl dark:text-white">{{ __('Thanks for telling me') }}</h1>
            <flux:text size="xl" class="mt-6 text-pretty">{{ __('I read every message myself. If you left your email, I\'ll reply there.') }}</flux:text>
            <flux:button href="/roadmap" icon="arrow-left" class="mt-10">{{ __('Back to the roadmap') }}</flux:button>
        </div>
    </section>
</x-layouts.marketing>
