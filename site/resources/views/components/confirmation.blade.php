@props(['eyebrow', 'heading', 'backHref', 'backLabel'])

<section class="flex flex-1 flex-col justify-center py-24 sm:py-32">
    <div class="mx-auto max-w-2xl px-6 text-center lg:px-8">
        <flux:text class="font-semibold text-accent-content">{{ $eyebrow }}</flux:text>
        <h1 class="mt-4 text-4xl font-medium tracking-tight text-balance text-zinc-950 sm:text-5xl dark:text-white">{{ $heading }}</h1>

        {{ $slot }}

        <flux:button :href="$backHref" icon="arrow-left" class="mt-10">{{ $backLabel }}</flux:button>
    </div>
</section>
