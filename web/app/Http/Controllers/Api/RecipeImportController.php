<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Recipes\CreateRecipe;
use App\Actions\Recipes\DownloadRecipePhoto;
use App\Actions\Recipes\ImportRecipeFromUrl;
use App\Actions\Recipes\RecipePageUnavailable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ImportRecipeRequest;
use App\Http\Resources\RecipeResource;
use App\Models\Recipe;
use App\Models\Team;
use App\Support\ClientUuid;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Throwable;

class RecipeImportController extends Controller
{
    public function __invoke(ImportRecipeRequest $request, Team $team, ImportRecipeFromUrl $import, CreateRecipe $create, DownloadRecipePhoto $downloadPhoto): JsonResponse
    {
        $uuid = $request->validated('client_uuid');
        $existing = $uuid === null ? null : $team->recipes()->withTrashed()->firstWhere('client_uuid', $uuid);

        if ($existing !== null) {
            return RecipeResource::make($existing)->response();
        }

        $data = $this->read($request, $import);

        $recipe = ClientUuid::firstOrCreate(
            $team->recipes()->withTrashed(),
            $uuid,
            fn (): Recipe => $create->handle($team, [
                ...array_filter(Arr::except($data, 'image'), fn (mixed $value): bool => $value !== null),
                'photo' => $downloadPhoto->handle($data['image']),
                'client_uuid' => $uuid,
            ], photoIsOptional: true),
        );

        return RecipeResource::make($recipe)
            ->response()
            ->setStatusCode($recipe->wasRecentlyCreated ? 201 : 200);
    }

    public function preview(ImportRecipeRequest $request, Team $team, ImportRecipeFromUrl $import): JsonResponse
    {
        return response()->json(['data' => $this->read($request, $import)]);
    }

    /** @return array<string, mixed> */
    private function read(ImportRecipeRequest $request, ImportRecipeFromUrl $import): array
    {
        try {
            $data = $import->handle($request->validated('url'));
        } catch (RecipePageUnavailable $exception) {
            throw ValidationException::withMessages(['url' => $exception->getMessage()])->status(424);
        } catch (Throwable) {
            throw ValidationException::withMessages(['url' => 'No recipe data found on this page.']);
        }

        throw_if(blank($data['name'] ?? null), ValidationException::withMessages(['url' => 'No recipe name found on this page.']));

        return $data;
    }
}
