<?php

declare(strict_types=1);

namespace App\Actions\Recipes;

use App\Models\Recipe;
use App\Models\Team;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Throwable;

class CreateRecipe
{
    /**
     * Create a recipe. Its photo is stored first, so the recipe is only created once the photo is safely saved.
     * An optional photo that can't be saved is left off and reported instead of stopping the recipe.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws RecipePhotoNotSaved
     */
    public function handle(Team $team, array $data, bool $withoutParentPhoto = false, bool $photoIsOptional = false): Recipe
    {
        $photo = Arr::pull($data, 'photo');
        $paths = $photo instanceof UploadedFile ? $this->storePhoto($team, $data, $photo, $photoIsOptional) : [];

        try {
            $recipe = $team->recipes()->create([...$data, ...$paths]);
        } catch (Throwable $exception) {
            (new StoreRecipePhoto)->discard(array_values($paths));

            throw $exception;
        }

        if ($paths === [] && $recipe->parent_id !== null && ! $withoutParentPhoto) {
            $parent = $team->recipes()->withTrashed()->find($recipe->parent_id);

            if ($parent !== null) {
                (new CopyRecipePhoto)->handle($parent, $recipe);
            }
        }

        return $recipe;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{photo_path?: string, thumb_path?: string|null}
     */
    private function storePhoto(Team $team, array $data, UploadedFile $photo, bool $photoIsOptional): array
    {
        try {
            return (new StoreRecipePhoto)->handle($team->id, (string) ($data['name'] ?? ''), $photo);
        } catch (RecipePhotoNotSaved $exception) {
            throw_unless($photoIsOptional, $exception);

            report($exception);

            return [];
        }
    }
}
