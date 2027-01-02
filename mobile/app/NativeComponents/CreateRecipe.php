<?php

namespace App\NativeComponents;

use App\Actions\ImportRecipe;
use App\Concerns\ChecksSunnySync;
use App\Concerns\ManagesRecipeForm;
use App\Http\Integrations\Sunny\SunnyStore;
use App\Http\Integrations\Sunny\SunnySyncCoordinator;
use App\Http\Integrations\Sunny\SunnyTeam;
use App\Http\Integrations\Sunny\SunnyTokenStore;
use App\Models\Recipe;
use App\Support\Offline;
use App\Support\RecipePageData;
use FirstlightUI\ShareReceiver\Events\ShareReceived;
use FirstlightUI\ShareReceiver\Facades\ShareReceiver;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Native\Mobile\AsyncTask;
use Native\Mobile\Attributes\Computed;
use Native\Mobile\Attributes\On;
use RuntimeException;

class CreateRecipe extends Component
{
    use ChecksSunnySync;
    use ManagesRecipeForm;

    private const IMPORTED_FIELDS = ['name', 'tags', 'servings', 'prepTime', 'cookTime', 'totalTime', 'description', 'ingredients', 'instructions', 'nutrition'];

    protected bool $hidesTabBar = true;

    public bool $importing = false;

    public string $importProblem = '';

    public string $importMessage = '';

    public bool $importDismissed = false;

    public ?string $importUrl = null;

    /** @var array<string, string|list<string>>|null */
    public ?array $imported = null;

    public ?string $importedUrl = null;

    /**
     * The recipe structured data Safari read from the page that was shared, for that link only.
     *
     * @var array{url: string, data: string}|null
     */
    protected ?array $sharedPage = null;

    public function mount(): void
    {
        if (app(SunnyStore::class)->lastSyncedAt() === null) {
            $this->replaceStack('/');

            return;
        }

        $this->initializeTeam();
        $this->importSharedLink();
    }

    public function onResume(): void
    {
        if ($this->importing) {
            $this->importing = false;
            $this->importRecipe();
        }
    }

    public function onBackPressed(): void
    {
        if ($this->nativeRouter?->isRootScreen()) {
            $this->replaceStack('/recipes');

            return;
        }

        $this->back();
    }

    #[On(ShareReceived::class)]
    public function importSharedLink(): void
    {
        if ($this->importing || $this->hasDraft()) {
            return;
        }

        $link = null;

        foreach (ShareReceiver::pending() as $share) {
            $link = $share->urls()[0] ?? $link;
            ShareReceiver::delete($share->id);
        }

        if ($link?->url === null) {
            return;
        }

        $url = $link->url;
        $pageData = RecipePageData::from($link->structuredData);
        $this->sharedPage = $pageData === null ? null : ['url' => trim($url), 'data' => $pageData];

        $this->source = $url;
        $this->updatedSource($url);
        $this->importRecipe();
    }

    /**
     * @return array{url: string, host: string, path: string, initial: string, state: string, message: string}|null
     */
    #[Computed]
    public function importCard(): ?array
    {
        $link = $this->sourceLink();

        if ($link === null || $this->importDismissed) {
            return null;
        }

        $state = match (true) {
            $this->importing => 'importing',
            $this->importProblem !== '' => $this->importProblem,
            $link['url'] === $this->importedUrl => 'imported',
            default => 'ready',
        };

        $message = $state === 'no-recipe'
            ? ($link['path'] === '' ? 'That looks like a home page.' : $this->importMessage).' Try the link to the recipe itself, or fill it in yourself.'
            : $this->importMessage;

        return [...$link, 'state' => $state, 'message' => $message];
    }

    public function updatedSource(string $value): void
    {
        if (trim($value) !== $this->importUrl) {
            $this->importProblem = '';
            $this->importMessage = '';
            $this->importDismissed = false;
        }
    }

    public function importRecipe(): void
    {
        $link = $this->sourceLink();

        if ($this->importing || $link === null) {
            return;
        }

        $this->importUrl = $link['url'];
        $this->importDismissed = false;
        $this->importProblem = '';
        $this->importMessage = '';
        $team = app(SunnyTeam::class)->current();

        if ($team === null || $team->id !== $this->teamId || blank($team->slug)) {
            $this->importFinished(['status' => 'error', 'message' => SunnySyncCoordinator::NO_TEAM_ADVICE]);

            return;
        }

        if (Offline::now()) {
            $this->importFinished(['status' => 'offline']);

            return;
        }

        try {
            $token = app(SunnyTokenStore::class)->get();
        } catch (RuntimeException) {
            $this->importFinished(['status' => 'error', 'message' => 'Unlock your phone, then try again.']);

            return;
        }

        if ($token === null) {
            $this->importFinished(['status' => 'error', 'message' => 'Sign in to import recipes.']);

            return;
        }

        $this->importing = true;
        [$teamSlug, $url] = [$team->slug, $link['url']];
        $pageData = ($this->sharedPage['url'] ?? null) === $url ? $this->sharedPage['data'] : null;

        AsyncTask::dispatch(static fn (): array => app(ImportRecipe::class)->handle($teamSlug, $url, $token, $pageData))
            ->finished(fn (array $result) => $this->importFinished($result))
            ->failed(fn () => $this->importFinished(['status' => 'error', 'message' => 'The import couldn’t start. Try again.']));
    }

    public function changeImportLink(): void
    {
        $this->source = '';
        $this->updatedSource('');
    }

    public function dismissImported(): void
    {
        $this->importDismissed = true;
    }

    public function fillInMyself(): void
    {
        $this->importDismissed = true;
    }

    public function save(): void
    {
        $this->error = $this->validationError();

        if ($this->error !== '') {
            return;
        }

        $this->saveRecord(Recipe::class, $this->recipePayload(), photoPath: $this->photoPath);
    }

    public function render(): View
    {
        return view('native.create-recipe');
    }

    /**
     * @param  array<string, mixed>  $event
     */
    protected function dispatchNativeEvent(array $event): void
    {
        $opensThisScreen = ($event['event'] ?? '') === '__deeplink' && ($event['payload']['uri'] ?? null) === '/recipes/create';

        if ($opensThisScreen && (ShareReceiver::pending() === [] || ! ($this->importing || $this->hasDraft()))) {
            $this->importSharedLink();

            return;
        }

        parent::dispatchNativeEvent($event);
    }

    protected function hasDraft(): bool
    {
        return $this->photoPath !== null
            || ! in_array(trim($this->source), ['', $this->importUrl], true)
            || array_filter(Arr::except($this->recipePayload(), 'source')) !== [];
    }

    /**
     * @param  array{status: string, recipe?: array<string, mixed>, message?: string}  $result
     */
    protected function importFinished(array $result): void
    {
        $this->importing = false;

        if ($result['status'] === 'imported') {
            $this->fillFromImport($result['recipe'] ?? []);

            return;
        }

        $this->importProblem = $result['status'];
        $this->importMessage = $result['message'] ?? '';
    }

    /**
     * @param  array<string, mixed>  $recipe
     */
    protected function fillFromImport(array $recipe): void
    {
        $imported = [];

        foreach (self::IMPORTED_FIELDS as $field) {
            $value = $recipe[Str::snake($field)] ?? null;
            $imported[$field] = $field === 'tags' ? array_values(array_filter((array) $value, is_string(...))) : (is_scalar($value) ? (string) $value : '');

            if (blank($this->{$field}) || $this->{$field} === ($this->imported[$field] ?? null)) {
                $this->{$field} = $imported[$field];
            }
        }

        $this->imported = $imported;
        $this->importedUrl = $this->sourceLink((string) ($recipe['source'] ?? ''))['url'] ?? $this->importUrl;
        $this->importUrl = $this->importedUrl;
        $this->source = (string) $this->importedUrl;
    }
}
