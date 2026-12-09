@use('App\Support\SunnyApp')
@use('Statamic\Facades\Entry')
@use('Statamic\Facades\Markdown')

@php
    $page = Entry::find($id);

    $items = Entry::query()
        ->where('collection', 'roadmap')
        ->whereStatus('published')
        ->orderBy('order')
        ->get()
        ->groupBy(fn ($item): string => (string) $item->get('stage'));

    $stages = [
        'now' => ['name' => __('Now'), 'sub' => __('Being built'), 'dot' => 'bg-accent ring-accent/15'],
        'next' => ['name' => __('Next'), 'sub' => __('After that'), 'dot' => 'bg-amber-400 ring-amber-200/60 dark:ring-amber-400/20'],
        'later' => ['name' => __('Later'), 'sub' => __('Ideas I mean to build'), 'dot' => 'bg-zinc-400 ring-zinc-400/20'],
    ];
@endphp

<x-layouts.marketing :title="(string) $title" :description="(string) $description">
    <section class="py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl items-end gap-x-16 gap-y-10 px-6 lg:grid-cols-[1fr_25rem] lg:px-8">
            <div>
                <flux:text class="font-semibold text-accent-content">{{ __('Roadmap') }}</flux:text>
                <h1 class="mt-4 max-w-[20ch] text-5xl font-medium tracking-tight text-balance text-zinc-950 sm:text-6xl dark:text-white">
                    {{ $page->get('heading') }}
                </h1>
                @if (filled($page->get('lead')))
                    <flux:text size="xl" class="mt-6 max-w-[52ch] text-pretty">{{ $page->get('lead') }}</flux:text>
                @endif
            </div>

            @if (filled($page->get('no_dates_heading')))
                <div class="rounded-2xl bg-zinc-50 p-6 dark:bg-white/5">
                    <div class="flex items-center gap-2.5 font-semibold text-zinc-950 dark:text-white">
                        <flux:icon.calendar variant="mini" class="text-accent" />
                        {{ $page->get('no_dates_heading') }}
                    </div>
                    <flux:text class="mt-2">{{ $page->get('no_dates_body') }}</flux:text>
                    <flux:button href="#feedback" variant="primary" icon="chat-bubble-left-ellipsis" class="mt-5">{{ __('Tell me what you think') }}</flux:button>
                </div>
            @endif
        </div>
    </section>

    <section aria-label="{{ __('Roadmap') }}" class="pb-16 sm:pb-24">
        <div class="mx-auto grid max-w-7xl items-start gap-6 px-6 lg:grid-cols-3 lg:px-8">
            @foreach ($stages as $stage => $column)
                @php($stageItems = $items->get($stage, collect()))

                <div id="{{ $stage }}">
                    <div class="px-1 pb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="size-2.5 shrink-0 rounded-full ring-4 {{ $column['dot'] }}"></span>
                            <h2 class="text-2xl font-medium tracking-tight text-zinc-950 dark:text-white">{{ $column['name'] }}</h2>
                            <flux:badge size="sm" class="ms-auto" :aria-label="trans_choice(':count item|:count items', $stageItems->count())">{{ $stageItems->count() }}</flux:badge>
                        </div>
                        <flux:text class="ms-5 mt-1">{{ $column['sub'] }}</flux:text>
                    </div>

                    @if ($stage === 'later')
                        <ul class="divide-y divide-zinc-950/5 rounded-2xl bg-zinc-50 px-5 dark:divide-white/10 dark:bg-white/5">
                            @foreach ($stageItems as $item)
                                <li class="py-4">
                                    <h3 class="font-medium text-zinc-950 dark:text-white">{{ $item->get('title') }}</h3>
                                    <flux:text class="mt-0.5 text-pretty">{{ $item->get('summary') }}</flux:text>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <ul class="flex flex-col gap-3">
                            @foreach ($stageItems as $item)
                                <li @class([
                                    'rounded-2xl p-5 shadow-xs ring-1',
                                    'ring-accent/35' => $stage === 'now',
                                    'ring-zinc-950/10 dark:ring-white/10' => $stage !== 'now',
                                ])>
                                    <h3 class="font-medium text-zinc-950 dark:text-white">{{ $item->get('title') }}</h3>
                                    <flux:text class="mt-1 text-pretty">{{ $item->get('summary') }}</flux:text>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <section id="feedback" class="scroll-mt-8 border-t border-zinc-950/5 py-16 sm:py-24 dark:border-white/10">
        <div class="mx-auto grid max-w-7xl items-start gap-x-16 gap-y-12 px-6 lg:grid-cols-[1fr_35rem] lg:px-8">
            <div>
                <x-home.section-intro :eyebrow="__('Weigh in')" :heading="$page->get('feedback_heading')" />

                <div class="text-lg text-pretty text-zinc-500 dark:text-white/70 [&_p]:mt-6 [&_p]:max-w-[56ch]">
                    {!! Markdown::parse((string) $page->get('feedback_body')) !!}
                </div>

                <div class="mt-8 flex items-center gap-3.5">
                    <img src="https://github.com/techenby.png" alt="" class="size-14 rounded-full object-cover ring-1 ring-zinc-950/10 dark:ring-white/10" />
                    <div class="font-medium text-zinc-950 dark:text-white">
                        Andy Swick
                        <flux:text>{{ __('Maker of SunnyHome') }}</flux:text>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ SunnyApp::url('feedback') }}" class="rounded-2xl p-6 shadow-xs ring-1 ring-zinc-950/10 dark:ring-white/10">
                <flux:heading size="lg">{{ __('Tell me what you think') }}</flux:heading>
                <flux:text class="mt-0.5">{{ __('No account needed.') }}</flux:text>

                <div class="mt-6 space-y-6">
                    <flux:textarea name="message" :label="__('Your message')" :placeholder="__('What would make SunnyHome better for your family?')" rows="5" maxlength="5000" required />

                    <flux:select name="about" :label="__('Which item is this about?')" :badge="__('Optional')">
                        <option value="">{{ __('Something not on the list') }}</option>
                        @foreach ($stages as $stage => $column)
                            <optgroup label="{{ $column['name'] }}">
                                @foreach ($items->get($stage, collect()) as $item)
                                    <option>{{ $item->get('title') }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </flux:select>

                    <flux:input type="email" name="email" :label="__('Email')" :badge="__('Only if you\'d like a reply')" placeholder="you@example.com" maxlength="255" autocomplete="email" />

                    <div class="hidden" aria-hidden="true">
                        <label>{{ __('Leave this empty') }} <input type="text" name="website" tabindex="-1" autocomplete="off" /></label>
                    </div>
                </div>

                @if (filled($page->get('feedback_privacy')))
                    <flux:text size="sm" class="mt-4">{{ $page->get('feedback_privacy') }}</flux:text>
                @endif

                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-zinc-950/5 pt-5 dark:border-white/10">
                    <flux:text>
                        {{ __('Prefer GitHub?') }}
                        <flux:link :href="config('sunny.github_url') . '/issues'" variant="subtle">{{ __('Open an issue') }}</flux:link>
                    </flux:text>
                    <flux:button type="submit" variant="primary" icon="paper-airplane">{{ __('Send') }}</flux:button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.marketing>
