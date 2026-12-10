@use('App\Icons\Android')
@use('App\Icons\Ios')
@use('App\Ui\Card')

<native:top-bar title="Recently deleted" back />

@if ($this->items === [])
    <column ref="deleted-empty" fill center class="gap-3 bg-theme-background px-6">
        <column class="h-[72] w-[72] items-center justify-center rounded-full bg-theme-primary/15">
            <icon :ios="Ios::Trash" :android="Android::DeleteOutline" :size="32" class="text-theme-primary-text" />
        </column>
        <x-ui.heading size="lg" class="text-center">Nothing deleted</x-ui.heading>
        <x-ui.text class="text-center">Everything’s been restored or deleted forever. Things you delete will wait here until you decide.</x-ui.text>
    </column>
@else
    @if ($selecting)
        @include('native.selection-bar', ['selectedItems' => $this->selectedItems, 'selectedAll' => $this->selectedAll, 'actions' => [
            ['ref' => 'selection-restore', 'label' => 'Restore', 'ios' => Ios::ArrowUturnBackward, 'android' => Android::Undo, 'hint' => 'Put what you picked back where it was', 'tap' => 'restoreSelected'],
            ['ref' => 'selection-delete-forever', 'label' => 'Delete forever', 'ios' => Ios::Trash, 'android' => Android::Delete, 'tap' => 'confirmDeleteForeverSelected'],
        ]])
    @endif

    <scroll-view ref="deleted-list" fill class="bg-theme-background">
        <column class="w-full gap-3 px-4 pt-2 {{ $selecting ? 'pb-[240]' : 'pb-8' }}">
            <x-ui.text class="px-1">Nothing here goes away on its own.</x-ui.text>

            @if ($error !== '')
                <text ref="deleted-error" class="text-base text-theme-destructive">{{ $error }}</text>
            @endif

            <row class="w-full items-center gap-3 px-1">
                <x-ui.heading size="lg" class="flex-1">Deleted things ({{ count($this->items) }})</x-ui.heading>
                @if ($selecting)
                    <x-ui.button ref="deleted-select-done" variant="secondary" a11y-label="Done" tap="stopSelecting">Done</x-ui.button>
                @else
                    <x-ui.button
                        ref="deleted-select"
                        variant="secondary"
                        :ios="Ios::CheckmarkCircle"
                        :android="Android::CheckCircleOutline"
                        a11y-label="Select"
                        a11y-hint="Pick several things to restore or delete forever"
                        tap="startSelecting"
                    >Select</x-ui.button>
                @endif
            </row>

            <column class="{{ Card::classes() }} w-full">
                @foreach ($this->items as $item)
                    @php($selected = $selecting && in_array($item['id'], $selectedIds, true))
                    <column ref="deleted-item-{{ $item['id'] }}" class="w-full {{ $selected ? 'bg-theme-primary/5 '.trim(($loop->first ? 'rounded-t-[17]' : '').' '.($loop->last ? 'rounded-b-[17]' : '')) : '' }}">
                        @if ($selecting)
                        <pressable
                            ref="deleted-row-{{ $item['id'] }}"
                            :a11y-label="$item['name'].', '.$item['supporting'].($selected ? ', selected' : '')"
                            class="min-h-12 w-full justify-center px-4 py-2"
                            @tap="toggleSelected({{ $item['id'] }})"
                        >
                            <row class="w-full items-center gap-4">
                                @if ($selected)
                                    <column class="h-6 w-6 items-center justify-center rounded-full bg-theme-primary">
                                        <icon :ios="Ios::Checkmark" :android="Android::Check" :size="14" class="text-theme-on-primary" />
                                    </column>
                                @else
                                    <column class="h-6 w-6 rounded-full border-2 border-theme-outline" />
                                @endif
                                <x-ui.avatar
                                    :src="$item['photo']"
                                    :alt="'Photo of '.$item['name']"
                                    :color="$item['type']->color()"
                                    :ios="$item['type']->iosIcon()"
                                    :android="$item['type']->androidIcon()"
                                />
                                <column class="flex-1 gap-0.5">
                                    <x-ui.heading size="lg">{{ $item['name'] }}</x-ui.heading>
                                    <x-ui.text>{{ $item['supporting'] }}</x-ui.text>
                                </column>
                            </row>
                        </pressable>
                        @else
                        <row class="w-full items-center pr-1">
                            <pressable
                                ref="deleted-row-{{ $item['id'] }}"
                                :a11y-label="$item['name'].', '.$item['supporting']"
                                class="min-h-12 flex-1 justify-center py-2 pl-4"
                                :menu="$this->itemMenu($item)"
                            >
                                <row class="w-full items-center gap-4">
                                    <x-ui.avatar
                                        :src="$item['photo']"
                                        :alt="'Photo of '.$item['name']"
                                        :color="$item['type']->color()"
                                        :ios="$item['type']->iosIcon()"
                                        :android="$item['type']->androidIcon()"
                                    />
                                    <column class="flex-1 gap-0.5">
                                        <x-ui.heading size="lg">{{ $item['name'] }}</x-ui.heading>
                                        <x-ui.text>{{ $item['supporting'] }}</x-ui.text>
                                    </column>
                                </row>
                            </pressable>
                            <x-ui.button
                                ref="deleted-more-{{ $item['id'] }}"
                                variant="text"
                                :ios="Ios::Ellipsis"
                                :android="Android::MoreHoriz"
                                :a11y-label="'More for '.$item['name']"
                                :menu="$this->itemMenu($item)"
                            />
                        </row>
                        @endif
                        @if ($item['emptied'])
                            <row class="w-full px-4 pb-3">
                                <row class="w-full items-start gap-2 rounded-xl bg-theme-surface-variant px-3 py-2">
                                    <icon :ios="Ios::InfoCircle" :android="Android::Info" :size="16" class="text-theme-on-surface-variant" />
                                    <x-ui.text size="sm" class="flex-1">Anything inside went to “Not in a place yet”, so it comes back empty.</x-ui.text>
                                </row>
                            </row>
                        @endif
                    </column>
                    @unless ($loop->last)
                        <divider class="{{ $selecting ? 'ml-[112]' : 'ml-[72]' }}" />
                    @endunless
                @endforeach
            </column>

            <row class="w-full items-start gap-2 px-1">
                <icon :ios="Ios::Mappin" :android="Android::Place" :size="16" class="text-theme-primary-text" />
                <x-ui.text size="sm" class="flex-1">Restore puts it back where it was. If that place was deleted too, it comes back under “Not in a place yet”.</x-ui.text>
            </row>
        </column>
    </scroll-view>
@endif
