<?php

namespace App\NativeComponents;

use App\Concerns\ChecksSunnySync;
use App\Concerns\MakesLocalChanges;
use App\Enums\ItemType;
use App\Http\Integrations\Sunny\Changes;
use App\Http\Integrations\Sunny\SunnyTeam;
use App\Icons\Android;
use App\Icons\Ios;
use App\Models\Item;
use App\Models\ItemPhoto;
use App\Support\Toast;
use App\Support\ToastAction;
use App\Ui\Menu;
use Carbon\CarbonImmutable;
use Illuminate\View\View;
use Native\Mobile\Attributes\Computed;
use Native\Mobile\Attributes\On;
use Native\Mobile\Edge\Elements\TopBarAction;
use Native\Mobile\Edge\Layouts\Builders\TabBarOptions;
use Native\Mobile\Events\Alert\ButtonPressed;
use Native\Mobile\Facades\Dialog;

class RecentlyDeletedInventory extends Component
{
    use ChecksSunnySync;
    use MakesLocalChanges;

    public string $error = '';

    public bool $selecting = false;

    /** @var list<int> */
    public array $selectedIds = [];

    /**
     * @return list<array{id: int, name: string, type: ItemType, photo: string|null, supporting: string, deleted: string, emptied: bool}>
     */
    #[Computed]
    public function items(): array
    {
        $items = Item::onlyTrashed()->forActiveTeam()->orderByDesc('deleted_at')->orderBy('name')->orderBy('id')->get();
        $places = Item::withTrashed()->forActiveTeam()->whereKey($items->pluck('parent_id')->filter()->unique())->pluck('name', 'id');
        $today = app(SunnyTeam::class)->current()?->today() ?? CarbonImmutable::today();

        return $items->map(function (Item $item) use ($places, $today): array {
            $deleted = $this->deletedOn($item->deleted_at->setTimezone($today->getTimezone()), $today);

            return [
                'id' => $item->id,
                'name' => $item->name,
                'type' => $item->type,
                'photo' => $item->thumb_path ?? $item->photo_url,
                'supporting' => $places->has($item->parent_id) ? 'Was in '.$places[$item->parent_id].' · '.$deleted : $deleted,
                'deleted' => $deleted,
                'emptied' => $item->type !== ItemType::Item,
            ];
        })->all();
    }

    /**
     * @param  array{id: int, name: string}  $item
     * @return list<TopBarAction>
     */
    public function itemMenu(array $item): array
    {
        return [
            Menu::item('deleted-restore-'.$item['id'], 'Restore', Ios::ArrowUturnBackward, Android::Undo, 'restore('.$item['id'].')', 'Restore '.$item['name']),
            Menu::delete('deleted-forever-'.$item['id'], 'Delete forever', 'confirmDeleteForever('.$item['id'].')', 'Delete '.$item['name'].' forever'),
        ];
    }

    public function restore(int $id): void
    {
        $restored = $this->change(fn (Changes $changes): Item => $changes->restore($id), 'Unable to restore on this phone. Try again.');

        if (! $restored->ok) {
            return;
        }

        $item = $restored->value;
        $parent = $item->parent_id === null ? null : Inventory::find($item->parent_id);

        $place = match (true) {
            $parent !== null => $parent['name'],
            $item->type === ItemType::Location => 'your home',
            default => '“Not in a place yet”',
        };

        Toast::success("Restored {$item->name} to {$place}", action: new ToastAction('Go there', 'go-to-restored', [
            'url' => $parent === null ? '/inventory' : '/inventory/'.$parent['id'],
        ]));
    }

    /**
     * @return list<array{id: int, name: string, type: ItemType, photo: string|null, supporting: string, deleted: string, emptied: bool}>
     */
    #[Computed]
    public function selectedItems(): array
    {
        return array_values(array_filter($this->items, fn (array $item): bool => in_array($item['id'], $this->selectedIds, true)));
    }

    #[Computed]
    public function selectedAll(): bool
    {
        return $this->items !== [] && count($this->selectedItems) === count($this->items);
    }

    public function startSelecting(): void
    {
        $this->selecting = true;
        $this->selectedIds = [];
        $this->forgetSelectedItems();
    }

    public function stopSelecting(): void
    {
        $this->selecting = false;
        $this->selectedIds = [];
        $this->forgetSelectedItems();
    }

    public function toggleSelected(int $id): void
    {
        if (in_array($id, $this->selectedIds, true)) {
            $this->selectedIds = array_values(array_diff($this->selectedIds, [$id]));
        } elseif (in_array($id, array_column($this->items, 'id'), true)) {
            $this->selectedIds = [...$this->selectedIds, $id];
        }

        $this->forgetSelectedItems();
    }

    public function toggleSelectAll(): void
    {
        $this->selectedIds = $this->selectedAll ? [] : array_column($this->items, 'id');
        $this->forgetSelectedItems();
    }

    public function restoreSelected(): void
    {
        $ids = array_column($this->selectedItems, 'id');

        if ($ids === []) {
            return;
        }

        if (count($ids) === 1) {
            $this->restore($ids[0]);

            if ($this->error === '') {
                $this->stopSelecting();
            }

            return;
        }

        $restored = $this->change(function (Changes $changes) use ($ids): void {
            foreach ($this->parentsFirst($ids) as $id) {
                $changes->restore($id);
            }
        }, 'Unable to restore them on this phone. Try again.');

        if (! $restored->ok) {
            return;
        }

        $this->stopSelecting();
        Toast::success(trans_choice('Restored :count thing|Restored :count things', count($ids)));
    }

    public function confirmDeleteForeverSelected(): void
    {
        $ids = array_column($this->selectedItems, 'id');
        $count = count($ids);

        if ($count === 0) {
            return;
        }

        if ($count === 1) {
            $this->confirmDeleteForever($ids[0]);

            return;
        }

        $hasPhotos = collect($this->selectedItems)->contains(fn (array $item): bool => $item['photo'] !== null)
            || ItemPhoto::query()->forCurrentServer()->whereIn('item_id', $ids)->exists();

        Dialog::alert(
            "Delete {$count} things forever?",
            "The {$count} things you picked".($hasPhotos ? ' and their photos' : '').' will be deleted for everyone on your team. You can’t undo this.',
            [
                ['label' => 'Cancel', 'style' => 'cancel'],
                ['label' => 'Delete', 'style' => 'destructive'],
            ],
        )->id('delete-forever-selected')->show();
    }

    public function deleteForeverSelected(): void
    {
        $ids = array_column($this->selectedItems, 'id');

        if ($ids === []) {
            return;
        }

        $deleted = $this->change(function (Changes $changes) use ($ids): void {
            foreach (array_reverse($this->parentsFirst($ids)) as $id) {
                $changes->deleteForever($id);
            }
        }, 'Unable to delete them on this phone. Try again.');

        if (! $deleted->ok) {
            return;
        }

        $this->stopSelecting();
        Toast::success(trans_choice('Deleted :count thing forever|Deleted :count things forever', count($ids)));
    }

    public function tabBarOptions(): ?TabBarOptions
    {
        return $this->selecting ? TabBarOptions::make()->hidden() : null;
    }

    #[On(Toast::ACTION_PRESSED, when: ['actionId' => 'go-to-restored'])]
    public function goToRestored(array $data): void
    {
        if ($data['url'] === '/inventory') {
            $this->back();

            return;
        }

        $this->navigate($data['url']);
    }

    public function confirmDeleteForever(int $id): void
    {
        $item = collect($this->items)->firstWhere('id', $id);

        if ($item === null) {
            return;
        }

        $hasPhotos = $item['photo'] !== null || ItemPhoto::query()->forCurrentServer()->where('item_id', $id)->exists();

        Dialog::alert('Delete '.$item['name'].' forever?', '“'.$item['name'].'”'.($hasPhotos ? ' and its photos' : '').' will be deleted for everyone on your team. You can’t undo this.', [
            ['label' => 'Cancel', 'style' => 'cancel'],
            ['label' => 'Delete', 'style' => 'destructive'],
        ])->id('delete-forever-'.$id)->show();
    }

    #[On(ButtonPressed::class)]
    public function onAlertButtonPressed(string $label, ?string $id = null): void
    {
        if ($label === 'Delete' && $id === 'delete-forever-selected') {
            $this->deleteForeverSelected();

            return;
        }

        if ($label === 'Delete' && $id !== null && preg_match('/^delete-forever-(-?\d+)$/', $id, $matches) === 1) {
            $this->deleteForever((int) $matches[1]);
        }
    }

    public function deleteForever(int $id): void
    {
        $deleted = $this->change(fn (Changes $changes) => $changes->deleteForever($id), 'Unable to delete on this phone. Try again.');

        if ($deleted->ok) {
            $this->stopSelecting();
        }
    }

    #[On('sunny-sync-complete')]
    public function onSyncComplete(string $status): void
    {
        if ($status === 'finished') {
            $this->refreshLocalSyncedData();
        }
    }

    protected function refreshLocalSyncedData(): void
    {
        unset($this->items);
        $this->selectedIds = array_values(array_intersect($this->selectedIds, array_column($this->items, 'id')));
        $this->forgetSelectedItems();
    }

    protected function forgetSelectedItems(): void
    {
        unset($this->selectedItems, $this->selectedAll);
    }

    /**
     * @param  list<int>  $ids
     * @return list<int>
     */
    protected function parentsFirst(array $ids): array
    {
        $parents = Item::onlyTrashed()->forActiveTeam()->whereKey($ids)->pluck('parent_id', 'id');
        $depth = function (int $id) use (&$depth, $parents): int {
            $parent = $parents[$id] ?? null;

            return $parent !== null && $parents->has($parent) ? 1 + $depth($parent) : 0;
        };

        return collect($ids)->sortBy($depth)->values()->all();
    }

    protected function deletedOn(CarbonImmutable $deletedAt, CarbonImmutable $today): string
    {
        return match (true) {
            $deletedAt->isSameDay($today) => 'Deleted today',
            $deletedAt->isSameDay($today->subDay()) => 'Deleted yesterday',
            $deletedAt->isSameYear($today) => 'Deleted '.$deletedAt->format('j M'),
            default => 'Deleted '.$deletedAt->format('j M Y'),
        };
    }

    public function render(): View
    {
        return view('native.recently-deleted-inventory');
    }
}
