<?php

declare(strict_types=1);

namespace App\Actions\Recipes;

use App\Actions\Photos\CreateThumbnail;
use App\Models\Recipe;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Stores a new recipe photo and its thumbnail under paths nothing else uses, so a recipe only points at them once they're safely written.
 */
class StoreRecipePhoto
{
    /**
     * @return array{photo_path: string, thumb_path: string|null}
     *
     * @throws RecipePhotoNotSaved
     */
    public function handle(int $teamId, string $name, UploadedFile $photo): array
    {
        $directory = "teams/{$teamId}/recipes";
        $path = $this->freshPath($directory, Str::slug($name) ?: 'recipe', $photo->extension() ?: 'jpg');

        try {
            $stored = $photo->storeAs($directory, basename($path));
            $written = $stored === $path && Storage::exists($path) && Storage::size($path) > 0;
        } catch (Throwable $exception) {
            $this->discard([$path]);

            throw new RecipePhotoNotSaved('The photo could not be saved.', previous: $exception);
        }

        if (! $written) {
            $this->discard([$path]);

            throw new RecipePhotoNotSaved('The photo could not be saved.');
        }

        return ['photo_path' => $path, 'thumb_path' => (new CreateThumbnail)->handle($path)];
    }

    /**
     * Delete photo files that were stored but never ended up on a recipe.
     *
     * @param  array<int, string|null>  $paths
     */
    public function discard(array $paths): void
    {
        foreach (array_filter($paths) as $path) {
            try {
                $deleted = Storage::delete($path);
            } catch (Throwable) {
                $deleted = false;
            }

            if (! $deleted) {
                Log::warning('A recipe photo that was never used could not be deleted.', ['path' => $path]);
            }
        }
    }

    private function freshPath(string $directory, string $slug, string $extension): string
    {
        $path = "{$directory}/{$slug}.{$extension}";

        $taken = Storage::exists($path) || Recipe::withTrashed()
            ->where(fn (Builder $query) => $query->where('photo_path', $path)->orWhere('thumb_path', $path))
            ->exists();

        return $taken ? "{$directory}/{$slug}-" . Str::lower(Str::random(8)) . ".{$extension}" : $path;
    }
}
