@php($count = count($selectedItems))

<native:bottom-bar>
    <column class="w-full px-4 pb-2">
        <column class="w-full gap-2.5 rounded-[28] p-3 glass android:bg-theme-surface">
            <row class="w-full items-center gap-3 px-1.5">
                <text ref="selection-count" font="semibold" max-lines="1" class="flex-1 text-base text-theme-on-surface">
                    {{ trans_choice('{0} Nothing picked yet|{1} :count thing picked|[2,*] :count things picked', $count) }}
                </text>
                <x-ui.button
                    ref="selection-all"
                    variant="text"
                    max-lines="1"
                    :a11y-label="$selectedAll ? 'Deselect all' : 'Select all'"
                    tap="toggleSelectAll"
                >{{ $selectedAll ? 'Deselect all' : 'Select all' }}</x-ui.button>
            </row>
            <column class="w-full gap-2.5">
                @foreach ($actions as $action)
                    <x-ui.button
                        :ref="$action['ref']"
                        :variant="$action['variant'] ?? ($loop->first ? 'primary' : 'secondary')"
                        class="w-full"
                        :ios="$action['ios']"
                        :android="$action['android']"
                        :a11y-label="$action['label']"
                        :a11y-hint="$action['hint'] ?? null"
                        :disabled="$count === 0"
                        :tap="$action['tap']"
                    >{{ $action['label'] }}</x-ui.button>
                @endforeach
            </column>
        </column>
    </column>
</native:bottom-bar>
