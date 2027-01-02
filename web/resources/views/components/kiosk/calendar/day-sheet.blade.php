<div
    wire:ignore
    x-data="{
        day: null,
        stacked: false,
        sheet(date) {
            const day = this.calendarIndex().days[date];

            if (! day) return null;

            return {
                ...day,
                groups: day.groups.map((group) => ({
                    ...group,
                    rows: group.rows.map((row) => ({ ...row, event: this.calendarEvent(row.key) })).filter((row) => row.event),
                })),
            };
        },
        open(date) {
            const day = this.sheet(date);

            if (! day) return;

            this.day = day;
            this.$flux.modal('calendar-day').show();
        },
        close() {
            this.$flux.modal('calendar-day').close();
        },
        reset() {
            this.day = null;
            this.stacked = false;
        },
        reconcile() {
            if (this.day === null) return;

            const day = this.sheet(this.day.date);

            if (! day) return this.close();

            this.day = day;
        },
    }"
    x-on:kiosk-calendar-day.window="open($event.detail)"
    x-on:kiosk-calendar-details-shown.window="stacked = day !== null"
    x-on:kiosk-calendar-details-hidden.window="stacked = false"
    x-on:kiosk-calendar-refreshed.window="reconcile()"
    x-on:kiosk-screensaver-shown.window="close()"
    x-on:close.capture="if ($event.target.matches('dialog') && ! $event.target.open) reset()"
>
    <flux:modal name="calendar-day" :closable="false" variant="bare" class="inset-0 m-0 h-dvh max-h-none w-dvw max-w-none p-0">
        <div class="flex size-full justify-end p-2" x-on:click.self="close()">
        <template x-if="day">
            {{-- Recedes to the left while event details stack on top, so its edge stays in view --}}
            <div
                data-day-sheet
                class="flex w-full max-w-xl origin-left flex-col overflow-hidden rounded-xl bg-white shadow-lg ring ring-black/5 transition duration-200 ease-out motion-reduce:transition-none dark:bg-zinc-800 dark:ring-zinc-700"
                x-bind:class="stacked && '-translate-x-10 scale-[0.96] brightness-75'"
                x-bind:data-stacked="stacked"
            >
                <div
                    class="flex shrink-0 items-start justify-between gap-4 px-7 py-6"
                    x-bind:class="day.today ? 'bg-blue-100 dark:bg-blue-900' : 'bg-zinc-50 dark:bg-zinc-900'"
                >
                    <div>
                        <div class="text-sm font-medium uppercase text-zinc-500 dark:text-zinc-300" x-text="day.weekday"></div>
                        <div class="text-3xl font-semibold text-zinc-900 dark:text-zinc-100" x-text="day.title"></div>
                        <div class="mt-1 text-zinc-600 dark:text-zinc-300" x-text="day.count"></div>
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

                <div class="min-h-0 flex-1 overflow-y-auto px-5 py-4">
                    <template x-for="group in day.groups" x-bind:key="group.label">
                        <div>
                            <div
                                x-show="group.label"
                                x-text="group.label"
                                class="px-1 pb-2 pt-4 text-sm font-medium uppercase text-zinc-500 dark:text-zinc-400"
                            ></div>

                            <div class="flex flex-col gap-3">
                                <template x-for="row in group.rows" x-bind:key="row.key">
                                    <div
                                        role="button"
                                        tabindex="0"
                                        x-bind:data-event-key="row.key"
                                        x-bind:data-event-style="row.event.look"
                                        x-bind:class="row.event.class"
                                        x-bind:style="row.event.style"
                                        class="flex min-h-16 cursor-pointer select-none items-center gap-4 rounded-lg px-4 py-3 active:opacity-75"
                                    >
                                        <div class="w-24 shrink-0 text-sm font-medium leading-snug">
                                            <div x-text="row.time"></div>
                                            <div class="text-(--event-muted)" x-show="row.until" x-text="row.until"></div>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <div class="truncate text-lg font-semibold" x-text="row.event.title"></div>
                                            <div class="flex items-center gap-1 truncate text-sm text-(--event-muted)" x-show="row.event.location">
                                                <flux:icon.map-pin variant="micro" class="shrink-0" />
                                                <span class="truncate" x-text="row.event.location"></span>
                                            </div>
                                        </div>

                                        <flux:icon.chevron-right class="size-5 shrink-0 text-(--event-muted)" />
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="flex shrink-0 items-center justify-between gap-4 border-t border-zinc-200 px-7 py-5 dark:border-zinc-700">
                    <div class="flex min-w-0 items-center gap-2 text-zinc-600 dark:text-zinc-300">
                        <template x-if="day.calendar">
                            <div class="flex min-w-0 items-center gap-2">
                                <span class="size-2.5 shrink-0 rounded-full" x-bind:style="`background: ${day.calendar.color}`"></span>
                                <span class="truncate" x-text="day.calendar.name"></span>
                            </div>
                        </template>
                    </div>

                    <flux:button
                        variant="primary"
                        icon:trailing="arrow-right"
                        class="h-14 px-6 text-lg"
                        x-on:click="$flux.modal('calendar-day').close(); $wire.openDay(day.date)"
                    >
                        {{ __('Open in Day view') }}
                    </flux:button>
                </div>
            </div>
        </template>
        </div>
    </flux:modal>
</div>
