<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Models\CalendarFeed;
use App\Models\Checklist;
use App\Models\ChecklistItem;
use App\Models\Item;
use App\Models\ItemPhoto;
use App\Models\Membership;
use App\Models\Recipe;
use App\Models\Routine;
use App\Models\RoutineOccurrenceStep;
use App\Models\Team;
use App\Models\User;
use App\Support\Recipes\RecipeLines;
use Carbon\CarbonInterval;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use SplTempFileObject;
use Throwable;
use ZipArchive;

class BuildTeamExport
{
    private ZipArchive $zip;

    private string $workspace;

    /** @var array<string, true> */
    private array $usedNames = [];

    /** @var array<int, array<int, string>> */
    private array $inventoryRows = [];

    /** @var array<int, array<int, string|null>> */
    private array $historyRows = [];

    /** Returns the path of a zip file on local disk; the caller deletes it. */
    public function handle(Team $team, User $user): string
    {
        $this->workspace = storage_path('framework/exports/' . Str::uuid());
        File::ensureDirectoryExists($this->workspace);

        $path = $this->workspace . '.zip';
        $this->zip = new ZipArchive;

        throw_unless($this->zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true, RuntimeException::class, 'Could not create the export zip.');

        try {
            $memberships = $team->memberships()->with('user')->get()->sortBy('user.name')->values();
            $members = $memberships->pluck('user');
            $recipes = $this->recipes($team);
            $lists = $this->lists($team, $user, $members);
            $inventory = $this->inventory($team);

            $this->addJson('household.json', [
                'exported_at' => now()->toIso8601String(),
                'exported_by' => ['name' => $user->name, 'email' => $user->email],
                'household' => [
                    'name' => $team->name,
                    'timezone' => $team->timezone,
                    'week_start' => $team->week_start,
                    'address' => $team->address,
                ],
                'members' => $memberships->map(fn (Membership $membership): array => [
                    'name' => $membership->user->name,
                    'email' => $membership->user->email,
                    'role' => $membership->role->value,
                ])->all(),
                'recipes' => $recipes,
                'lists' => $lists,
                'routines' => $this->routines($team, $user, $members),
                'inventory' => $inventory,
                'calendars' => $team->calendarFeeds()->orderBy('name')->get()->map(fn (CalendarFeed $feed): array => [
                    'name' => $feed->name,
                    'color' => $feed->color->value,
                ])->all(),
            ]);

            $this->addCsv('routine-history.csv', ['Routine', 'Date', 'Step', 'Done at', 'Done by'], $this->historyRows);

            $this->addCsv('lists.csv', ['List', 'Type', 'Personal', 'Item', 'Link', 'Done at', 'Done by'], collect($lists)->flatMap(
                fn (array $list): array => array_map(fn (array $item): array => [
                    $list['name'], $list['type'], $list['personal'] ? 'yes' : 'no', $item['name'], $item['url'], $item['completed_at'], $item['completed_by'],
                ], $list['items']),
            )->values()->all());

            $this->addCsv('inventory.csv', ['Name', 'Kind', 'Inside', 'Details', 'Photos'], $this->inventoryRows);

            $this->zip->addFromString('README.txt', $this->readme($team));
            $this->zip->close();
        } catch (Throwable $exception) {
            rescue(fn () => $this->zip->close(), report: false);
            File::delete($path);

            throw $exception;
        } finally {
            File::deleteDirectory($this->workspace);
        }

        return $path;
    }

    /** @return array<int, array<string, mixed>> */
    private function recipes(Team $team): array
    {
        return $team->recipes()->with('parent:id,name')->orderBy('name')->get()->map(function (Recipe $recipe): array {
            $slug = $this->uniqueName('recipes/' . (Str::slug($recipe->name) ?: 'recipe-' . $recipe->id));
            $photo = $this->addFile($recipe->photo_path, $slug . '-photo');

            $this->addJson($slug . '.json', $this->schemaOrg($recipe, $photo));

            return [
                'name' => $recipe->name,
                'description' => $recipe->description,
                'source' => $recipe->source,
                'servings' => $recipe->servings,
                'prep_time' => $recipe->prep_time,
                'cook_time' => $recipe->cook_time,
                'total_time' => $recipe->total_time,
                'tags' => $recipe->tags ?? [],
                'ingredients' => $this->lines($recipe->ingredients),
                'instructions' => $this->lines($recipe->instructions),
                'notes' => $recipe->notes,
                'nutrition' => $recipe->nutrition,
                'remix_of' => $recipe->parent?->name,
                'photo' => $photo,
                'file' => $slug . '.json',
                'created_at' => $recipe->created_at?->toIso8601String(),
                'updated_at' => $recipe->updated_at?->toIso8601String(),
            ];
        })->values()->all();
    }

    /** @return array<string, mixed> */
    private function schemaOrg(Recipe $recipe, ?string $photo): array
    {
        $ingredients = collect($recipe->ingredients ?? [])->reject(fn (array $row): bool => $row['type'] === 'heading')->pluck('text')->values()->all();

        $instructions = collect(RecipeLines::groups($recipe->instructions))->flatMap(function (array $group): array {
            $steps = array_map(fn (array $row): array => ['@type' => 'HowToStep', 'text' => $row['text']], $group['rows']);

            return $group['heading'] === null
                ? $steps
                : [['@type' => 'HowToSection', 'name' => $group['heading'], 'itemListElement' => $steps]];
        })->all();

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Recipe',
            'name' => $recipe->name,
            'description' => $recipe->description,
            'url' => Str::isUrl($recipe->source, ['http', 'https']) ? $recipe->source : null,
            'isBasedOn' => Str::isUrl($recipe->source, ['http', 'https']) ? null : $recipe->source,
            'image' => $photo === null ? null : basename($photo),
            'recipeYield' => $recipe->servings,
            'prepTime' => $this->duration($recipe->prep_time),
            'cookTime' => $this->duration($recipe->cook_time),
            'totalTime' => $this->duration($recipe->total_time),
            'keywords' => $recipe->tags ? implode(', ', $recipe->tags) : null,
            'recipeIngredient' => $ingredients,
            'recipeInstructions' => $instructions,
            'comment' => $recipe->notes ? ['@type' => 'Comment', 'text' => $recipe->notes] : null,
            'dateCreated' => $recipe->created_at?->toIso8601String(),
            'dateModified' => $recipe->updated_at?->toIso8601String(),
        ], fn (mixed $value): bool => filled($value));
    }

    private function duration(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        try {
            $interval = CarbonInterval::fromString($value);
        } catch (Throwable) {
            return null;
        }

        return $interval->totalSeconds > 0 ? $interval->cascade()->spec() : null;
    }

    /**
     * @param  list<array<string, mixed>>|null  $rows
     * @return list<array{type: string, text: string}>
     */
    private function lines(?array $rows): array
    {
        return array_map(fn (array $row): array => ['type' => $row['type'], 'text' => $row['text']], $rows ?? []);
    }

    /**
     * @param  Collection<int, User>  $members
     * @return array<int, array<string, mixed>>
     */
    private function lists(Team $team, User $user, Collection $members): array
    {
        $names = $members->pluck('name', 'id');

        return $team->checklists()
            ->where(fn (Builder $query) => $query->whereNull('user_id')->orWhere('user_id', $user->id))
            ->with('items')
            ->orderBy('name')
            ->get()
            ->map(fn (Checklist $list): array => [
                'name' => $list->name,
                'type' => $list->type->value,
                'personal' => $list->user_id !== null,
                'items' => $list->items->map(fn (ChecklistItem $item): array => [
                    'name' => $item->name,
                    'url' => $item->url,
                    'completed_at' => $item->completed_at?->toIso8601String(),
                    'completed_by' => $names[$item->completed_by] ?? null,
                ])->all(),
            ])->values()->all();
    }

    /**
     * @param  Collection<int, User>  $members
     * @return array<int, array<string, mixed>>
     */
    private function routines(Team $team, User $user, Collection $members): array
    {
        $names = $members->pluck('name', 'id');
        $today = $team->today()->toDateString();

        return $team->routines()
            ->where(fn (Builder $query) => $query->whereNull('user_id')->orWhere('user_id', $user->id))
            ->with(['steps' => fn ($query) => $query->orderBy('position')])
            ->orderBy('name')
            ->get()
            ->map(fn (Routine $routine): array => [
                'name' => $routine->name,
                'personal' => $routine->user_id !== null,
                'time_of_day' => $routine->time_of_day->value,
                'frequency' => $routine->frequency->value,
                'weekdays' => $routine->weekdays,
                'day_of_month' => $routine->day_of_month,
                'starts_on' => $routine->starts_on?->toDateString(),
                'is_active' => $routine->is_active,
                'steps' => $routine->steps->pluck('name')->all(),
                'history' => $this->history($routine, $today, $names),
            ])->values()->all();
    }

    /**
     * @param  Collection<int, string>  $names
     * @return array<int, array{date: string, steps: array<int, array{step: string|null, completed_at: string|null, completed_by: string|null}>}>
     */
    private function history(Routine $routine, string $today, Collection $names): array
    {
        $history = [];

        $routine->occurrences()
            ->where('due_on', '<=', $today)
            ->with('steps.step')
            ->oldest('due_on')
            ->orderBy('id')
            ->chunk(500, function (Collection $occurrences) use (&$history, $routine, $names): void {
                foreach ($occurrences as $occurrence) {
                    $date = $occurrence->due_on->toDateString();
                    $steps = $occurrence->steps->map(fn (RoutineOccurrenceStep $step): array => [
                        'step' => $step->step?->name,
                        'completed_at' => $step->completed_at?->toIso8601String(),
                        'completed_by' => $names[$step->completed_by] ?? null,
                    ])->values()->all();

                    foreach ($steps as $step) {
                        $this->historyRows[] = [$routine->name, $date, $step['step'], $step['completed_at'], $step['completed_by']];
                    }

                    $history[] = ['date' => $date, 'steps' => $steps];
                }
            });

        return $history;
    }

    /** @return array<int, array<string, mixed>> */
    private function inventory(Team $team): array
    {
        $items = $team->items()->with(['photos' => fn ($query) => $query->orderBy('position')->orderBy('id')])->orderBy('name')->get()->keyBy('id');

        return $items->values()->map(function (Item $item) use ($items): array {
            $base = 'inventory/photos/' . (Str::slug($item->name) ?: 'item') . '-' . $item->id;

            $inside = $this->ancestors($item, $items);
            $photos = $item->photos->values()
                ->map(fn (ItemPhoto $photo, int $index): ?string => $this->addFile($photo->path, $base . '-' . ($index + 1)))
                ->filter()
                ->values()
                ->all();

            $this->inventoryRows[] = [
                $item->name,
                $item->type->value,
                implode(' > ', $inside),
                collect($item->details)->map(fn (string $value, string $label): string => "{$label}: {$value}")->implode('; '),
                implode(', ', $photos),
            ];

            return [
                'id' => $item->id,
                'name' => $item->name,
                'kind' => $item->type->value,
                'inside_id' => $item->parent_id,
                'inside' => $inside,
                'details' => $item->details,
                'photos' => $photos,
            ];
        })->values()->all();
    }

    /**
     * @param  Collection<int, Item>  $items
     * @return list<string>
     */
    private function ancestors(Item $item, Collection $items): array
    {
        $names = [];
        $seen = [];
        $parent = $items->get($item->parent_id);

        while ($parent !== null && ! isset($seen[$parent->id])) {
            $seen[$parent->id] = true;
            array_unshift($names, $parent->name);
            $parent = $items->get($parent->parent_id);
        }

        return $names;
    }

    private function addFile(?string $path, string $name): ?string
    {
        if (blank($path)) {
            return null;
        }

        $stream = Storage::readStream($path);

        if ($stream === null) {
            return null;
        }

        $extension = pathinfo($path, PATHINFO_EXTENSION) ?: 'jpg';
        $entry = $this->uniqueName($name) . '.' . strtolower($extension);
        $local = $this->workspace . '/' . Str::uuid() . '.' . $extension;

        file_put_contents($local, $stream);
        fclose($stream);

        $this->zip->addFile($local, $entry);

        return $entry;
    }

    private function addJson(string $name, mixed $data): void
    {
        $this->zip->addFromString($name, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }

    /**
     * @param  list<string>  $header
     * @param  array<int, array<int, mixed>>  $rows
     */
    private function addCsv(string $name, array $header, array $rows): void
    {
        $csv = new SplTempFileObject;
        $csv->fwrite("\u{FEFF}");
        $csv->fputcsv($header, escape: '');

        foreach ($rows as $row) {
            $csv->fputcsv(array_map($this->csvCell(...), $row), escape: '');
        }

        $size = (int) $csv->ftell();
        $csv->rewind();
        $this->zip->addFromString($name, $csv->fread(max($size, 1)) ?: '');
    }

    private function csvCell(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'" . $value : $value;
    }

    private function uniqueName(string $name): string
    {
        $candidate = $name;

        for ($suffix = 2; isset($this->usedNames[$candidate]); $suffix++) {
            $candidate = "{$name}-{$suffix}";
        }

        $this->usedNames[$candidate] = true;

        return $candidate;
    }

    private function readme(Team $team): string
    {
        return <<<TXT
        {$team->name}: your SunnyHome download

        household.json        Everything in one file: the household, its members,
                              recipes, lists, routines and their history,
                              inventory and calendar names.
        recipes/              One file per recipe in the schema.org Recipe format,
                              which many recipe apps can import, with its photo.
        lists.csv             Every list item, ready for a spreadsheet.
        routine-history.csv   Every past day of each routine: which steps were
                              done, when and by whom.
        inventory.csv         Every place, storage spot and thing, with where it lives.
        inventory/photos/     Photos of your things, named after them.

        Lists and routines include the household's own and your personal ones.
        Other members' personal lists and routines are theirs to download.
        Calendars list their names only: the private feed addresses are left out.

        TXT;
    }
}
