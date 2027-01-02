<div
    wire:ignore
    x-data="{
        key: null,
        event: null,
        open(key) {
            const event = this.calendarEvent(key);

            if (! event) return;

            this.key = key;
            this.event = event;
            this.$flux.modal('calendar-event').show();
            this.$dispatch('kiosk-calendar-details-shown');
        },
        close() {
            this.$flux.modal('calendar-event').close();
        },
        reset() {
            this.key = null;
            this.event = null;
            this.$dispatch('kiosk-calendar-details-hidden');
        },
        reconcile() {
            if (this.key === null) return;

            const event = this.calendarEvent(this.key);

            if (! event) return this.close();

            this.event = event;
        },
    }"
    x-on:kiosk-calendar-event.window="open($event.detail)"
    x-on:kiosk-calendar-refreshed.window="reconcile()"
    x-on:kiosk-screensaver-shown.window="close()"
    x-on:close.capture="if ($event.target.matches('dialog') && ! $event.target.open) reset()"
>
    <flux:modal name="calendar-event" :closable="false" variant="bare" class="inset-0 m-0 h-dvh max-h-none w-dvw max-w-none p-0">
        <div class="flex size-full justify-end p-2" x-on:click.self="close()">
        <template x-if="event">
            <div data-event-details class="flex w-full max-w-xl flex-col overflow-hidden rounded-xl bg-white text-zinc-900 shadow-lg ring ring-black/5 dark:bg-zinc-800 dark:text-zinc-100 dark:ring-zinc-700">
                {{-- Only the calendar and the close button stay put, so a long title can't push the close button or the details out of reach --}}
                <div class="flex shrink-0 items-center justify-between gap-4 bg-zinc-50 px-7 py-4 dark:bg-zinc-900">
                    <span class="inline-flex min-w-0 items-center gap-2 rounded-full bg-zinc-100 px-3 py-1 text-base font-medium dark:bg-zinc-700">
                        <span class="size-2.5 shrink-0 rounded-full" x-bind:style="`background: ${event.color}`"></span>
                        <span class="truncate" x-text="event.calendar"></span>
                    </span>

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

                <div data-event-details-body class="flex min-h-0 flex-1 flex-col gap-5 overflow-y-auto px-7 py-6 text-xl">
                    <h2 class="text-3xl font-semibold leading-tight wrap-break-word" x-text="event.title"></h2>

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
                        <div data-event-notes class="min-w-0 wrap-break-word whitespace-pre-line" x-text="event.description"></div>
                    </div>
                </div>
            </div>
        </template>
        </div>
    </flux:modal>
</div>
