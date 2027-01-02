<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Recipes;

use App\Actions\Photos\CreateThumbnail;
use App\Actions\Recipes\CreateRecipe;
use App\Actions\Recipes\DownloadRecipePhoto;
use App\Actions\Recipes\RecipePhotoNotSaved;
use App\Actions\Recipes\UpdateRecipe;
use App\Models\Recipe;
use App\Rules\RecipeLines as RecipeLinesRule;
use App\Support\Recipes\RecipeLines;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;
use Throwable;

class RecipeForm extends Form
{
    public ?Recipe $editingRecipe = null;

    public string $name = '';

    /** @var string[] */
    public array $tags = [];

    public ?string $source = null;

    public ?string $servings = null;

    public ?string $prep_time = null;

    public ?string $cook_time = null;

    public ?string $total_time = null;

    public ?string $description = null;

    public ?string $ingredients = null;

    public ?string $instructions = null;

    public ?string $notes = null;

    public ?string $nutrition = null;

    public ?TemporaryUploadedFile $photo = null;

    public ?string $existingPhotoUrl = null;

    public bool $removePhoto = false;

    public ?string $importedPhoto = null;

    public ?int $parent_id = null;

    public function load(Recipe $recipe): void
    {
        $this->fill([
            'editingRecipe' => $recipe,
            'name' => $recipe->name,
            'tags' => $recipe->tags ?? [],
            'source' => $recipe->source,
            'servings' => $recipe->servings,
            'prep_time' => $recipe->prep_time,
            'cook_time' => $recipe->cook_time,
            'total_time' => $recipe->total_time,
            'description' => $recipe->description,
            'ingredients' => RecipeLines::text($recipe->ingredients),
            'instructions' => RecipeLines::text($recipe->instructions),
            'notes' => $recipe->notes,
            'nutrition' => $recipe->nutrition,
            'parent_id' => $recipe->parent_id,
            'existingPhotoUrl' => $recipe->photo_path ? Storage::temporaryUrl($recipe->photo_path, now()->addMinutes(30)) : null,
        ]);
    }

    /**
     * Fill the form from an imported recipe. Its photo becomes a pending upload, so it shows as a preview and is saved with the form.
     * A photo someone picked themselves is kept; one from an earlier import is replaced.
     *
     * @param  array<string, mixed>  $data
     */
    public function fillFromImport(array $data): void
    {
        $image = Arr::pull($data, 'image');

        $this->fill(array_filter($data));

        $pickedOwnPhoto = $this->photo !== null && $this->photo->getFilename() !== $this->importedPhoto;

        if ($pickedOwnPhoto) {
            return;
        }

        $download = resolve(DownloadRecipePhoto::class)->handle($image);
        $pending = $download instanceof UploadedFile ? $this->temporaryUpload($download) : null;

        if ($pending === null) {
            return;
        }

        $this->photo?->delete();
        $this->photo = $pending;
        $this->importedPhoto = $pending->getFilename();
    }

    public function save(): void
    {
        if ($this->photo !== null && (! $this->photo->exists() || $this->photo->getSize() === 0)) {
            $this->photo = null;

            throw ValidationException::withMessages([
                "{$this->getPropertyName()}.photo" => __('The photo was waiting too long and is gone. Add it again.'),
            ]);
        }

        $this->validate();

        $data = $this->except(['editingRecipe', 'parent_id', 'existingPhotoUrl', 'removePhoto', 'importedPhoto']);

        try {
            if ($this->editingRecipe) {
                (new UpdateRecipe)->handle($this->editingRecipe, $data, $this->removePhoto);
            } else {
                (new CreateRecipe)->handle(Auth::user()->currentTeam, $data);
            }
        } catch (RecipePhotoNotSaved) {
            throw ValidationException::withMessages([
                "{$this->getPropertyName()}.photo" => __('The photo couldn’t be saved. Try again.'),
            ]);
        }

        $this->reset();
    }

    /**
     * Store a downloaded photo the way Livewire stores an upload. The original name goes in the file name, as Livewire does on S3, so no separate metadata file is left behind.
     */
    private function temporaryUpload(UploadedFile $file): ?TemporaryUploadedFile
    {
        $filename = TemporaryUploadedFile::generateHashNameWithOriginalNameEmbedded($file);
        $path = FileUploadConfiguration::path($filename);
        $storage = FileUploadConfiguration::storage();

        try {
            $written = $storage->put($path, $file->getContent()) && $storage->size($path) === $file->getSize();
        } catch (Throwable $exception) {
            report($exception);
            $written = false;
        }

        if ($written) {
            return TemporaryUploadedFile::createFromLivewire($filename);
        }

        rescue(fn () => $storage->delete($path), report: true);

        return null;
    }

    /** @return array<string, mixed> */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'tags' => ['nullable', 'array', 'max:50'],
            'tags.*' => ['string', 'max:255'],
            'source' => ['nullable', 'string', 'max:500'],
            'servings' => ['nullable', 'string', 'max:50'],
            'prep_time' => ['nullable', 'string', 'max:50'],
            'cook_time' => ['nullable', 'string', 'max:50'],
            'total_time' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:20000'],
            'ingredients' => ['nullable', 'string', 'max:' . RecipeLinesRule::MAX_CHARACTERS],
            'instructions' => ['nullable', 'string', 'max:' . RecipeLinesRule::MAX_CHARACTERS],
            'notes' => ['nullable', 'string', 'max:20000'],
            'nutrition' => ['nullable', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'max:' . CreateThumbnail::MAX_KILOBYTES, CreateThumbnail::DIMENSIONS_RULE],
            'parent_id' => ['nullable', 'integer', 'exists:recipes,id'],
        ];
    }

    /** @return array<string, string> */
    protected function messages(): array
    {
        return [
            'photo.max' => __('The photo can be up to :size MB.', ['size' => CreateThumbnail::MAX_KILOBYTES / 1024]),
        ];
    }
}
