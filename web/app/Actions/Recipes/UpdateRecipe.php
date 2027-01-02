<?php

declare(strict_types=1);

namespace App\Actions\Recipes;

use App\Models\Recipe;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Throwable;

class UpdateRecipe
{
    /**
     * Update a recipe. A new photo is stored first, and the old files are only deleted once the recipe points at the new ones.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws RecipePhotoNotSaved
     */
    public function handle(Recipe $recipe, array $data, bool $removePhoto = false): Recipe
    {
        $photo = Arr::pull($data, 'photo');
        $oldPaths = [$recipe->photo_path, $recipe->thumb_path];

        $paths = match (true) {
            $photo instanceof UploadedFile => (new StoreRecipePhoto)->handle($recipe->team_id, (string) ($data['name'] ?? $recipe->name), $photo),
            $removePhoto => ['photo_path' => null, 'thumb_path' => null],
            default => [],
        };

        try {
            $recipe->update([...$data, ...$paths]);
        } catch (Throwable $exception) {
            if ($photo instanceof UploadedFile) {
                (new StoreRecipePhoto)->discard(array_values($paths));
            }

            throw $exception;
        }

        if ($paths !== []) {
            (new DeleteUnusedRecipePhotos)->handle($oldPaths);
        }

        return $recipe;
    }
}
