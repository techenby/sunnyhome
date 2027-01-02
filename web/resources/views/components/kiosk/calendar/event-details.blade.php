<div
    wire:ignore
    x-data="{
        key: null,
        event: null,
        qr: '',
        index() {
            return JSON.parse(document.querySelector('[data-calendar-index]').dataset.calendarIndex);
        },
        open(key) {
            const event = this.index().events[key];

            if (! event) return;

            this.key = key;
            this.show(event, true);
            this.$flux.modal('calendar-event').show();
            this.$dispatch('kiosk-calendar-details-shown');
        },
        show(event, fresh) {
            const urlChanged = fresh || event.url !== this.event?.url;

            this.event = event;

            if (! urlChanged) return;

            this.qr = '';

            if (event.url) this.$wire.linkQrCode(event.url).then((svg) => { if (this.event?.url === event.url) this.qr = svg });
        },
        close() {
            this.$flux.modal('calendar-event').close();
        },
        reset() {
            this.key = null;
            this.event = null;
            this.qr = '';
            this.$dispatch('kiosk-calendar-details-hidden');
        },
        reconcile() {
            if (this.key === null) return;

            const event = this.index().events[this.key];

            event ? this.show(event, false) : this.close();
        },
    }"
    x-on:kiosk-calendar-event.window="open($event.detail)"
    x-on:kiosk-calendar-refreshed.window="reconcile()"
    x-on:kiosk-screensaver-shown.window="close()"
    x-on:close.capture="if ($event.target.matches('dialog')) reset()"
>
    <flux:modal name="calendar-event" :closable="false" variant="bare" class="inset-0 m-0 h-dvh max-h-none w-dvw max-w-none p-0">
        <div class="flex size-full justify-end p-2" x-on:click.self="close()">
        <template x-if="event">
            <div data-event-details class="flex w-full max-w-xl flex-col overflow-hidden rounded-xl bg-white text-zinc-900 shadow-lg ring ring-black/5 dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700">
                <div class="flex shrink-0 items-start justify-between gap-4 bg-zinc-50 px-7 py-6 dark:bg-zinc-900">
                    <div class="min-w-0">
                        <span class="inline-flex items-center gap-2 rounded-full bg-zinc-100 px-3 py-1 text-base font-medium dark:bg-zinc-700">
                            <span class="size-2.5 rounded-full" x-bind:style="`background: ${event.color}`"></span>
                            <span x-text="event.calendar"></span>
                        </span>

                        <h2 class="mt-3 text-3xl font-semibold leading-tight wrap-break-word" x-text="event.title"></h2>
                    </div>

                    <flux:modal.close>
                        <button
                            type="button"
                            class="flex size-14 shrink-0 items-center justify-center rounded-xl border border-zinc-900/10 text-zinc-600 active:bg-zinc-900/5 dark:border-white/15 dark:text-zinc-200 dark:active:bg-white/10"
                            aria-label="{{ __('Close') }}"
                        >
                            <flux:icon.x-mark class="size-7" />
                        </button>
                    </flux:modal.close>
                </div>

                <div class="flex min-h-0 flex-1 flex-col gap-5 overflow-y-auto px-7 py-6 text-xl">
                    <div class="flex gap-4">
                        <flux:icon.clock class="mt-1 size-6 shrink-0 text-zinc-400" />
                        <div>
                            <div class="font-semibold" x-text="event.when"></div>
                            <div class="text-zinc-500 dark:text-zinc-400" x-show="event.date" x-text="event.date"></div>
                        </div>
                    </div>

                    <div class="flex gap-4" x-show="event.location">
                        <flux:icon.map-pin class="mt-1 size-6 shrink-0 text-zinc-400" />
                        <div class="min-w-0 wrap-break-word font-semibold" x-text="event.location"></div>
                    </div>

                    <div class="flex gap-4" x-show="event.description">
                        <flux:icon.document-text class="mt-1 size-6 shrink-0 text-zinc-400" />
                        <div class="min-w-0 wrap-break-word whitespace-pre-line" x-text="event.description"></div>
                    </div>

                    <div x-show="event.url" class="flex items-center gap-5 rounded-xl border border-zinc-200 p-4 dark:border-zinc-600">
                        <div data-event-qr class="flex size-40 shrink-0 items-center justify-center rounded-lg bg-white p-2 [&_svg]:size-full" x-html="qr"></div>
                        <div class="min-w-0">
                            <div class="text-base font-semibold">{{ __('Scan to open the link') }}</div>
                            <div class="truncate text-sm text-zinc-500 dark:text-zinc-400" x-text="event.url?.replace(/^https?:\/\//, '')"></div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        </div>
    </flux:modal>
</div>
