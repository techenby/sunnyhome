<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Recipes\CreateRecipe;
use App\Actions\Recipes\ImportRecipeFromPageData;
use App\Actions\Recipes\ImportRecipeFromUrl;
use App\Actions\Recipes\RecipePageUnavailable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ImportRecipeRequest;
use App\Http\Resources\RecipeResource;
use App\Models\Recipe;
use App\Models\Team;
use App\Support\ClientUuid;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Throwable;

class RecipeImportController extends Controller
{
    public function __invoke(ImportRecipeRequest $request, Team $team, ImportRecipeFromUrl $import, ImportRecipeFromPageData $importPage, CreateRecipe $create): JsonResponse
    {
        $uuid = $request->validated('client_uuid');
        $existing = $uuid === null ? null : $team->recipes()->withTrashed()->firstWhere('client_uuid', $uuid);

        if ($existing !== null) {
            return RecipeResource::make($existing)->response();
        }

        $data = $this->read($request, $import, $importPage);

        $recipe = ClientUuid::firstOrCreate(
            $team->recipes()->withTrashed(),
            $uuid,
            fn (): Recipe => $create->handle($team, [...array_filter($data, fn (mixed $value): bool => $value !== null), 'client_uuid' => $uuid]),
        );

        return RecipeResource::make($recipe)
            ->response()
            ->setStatusCode($recipe->wasRecentlyCreated ? 201 : 200);
    }

    public function preview(ImportRecipeRequest $request, Team $team, ImportRecipeFromUrl $import, ImportRecipeFromPageData $importPage): JsonResponse
    {
        return response()->json(['data' => $this->read($request, $import, $importPage)]);
    }

    /** @return array<string, mixed> */
    private function read(ImportRecipeRequest $request, ImportRecipeFromUrl $import, ImportRecipeFromPageData $importPage): array
    {
        $data = $this->readPageData($request, $importPage);

        if ($data !== null) {
            return $data;
        }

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

    /**
     * The recipe in the structured data the phone read from the page, when it sent any. Data
     * without a usable recipe falls back to reading the link, as if none was sent.
     *
     * @return array<string, mixed>|null
     */
    private function readPageData(ImportRecipeRequest $request, ImportRecipeFromPageData $importPage): ?array
    {
        $pageData = $request->validated('page_data');

        if (blank($pageData)) {
            return null;
        }

        try {
            $data = $importPage->handle($pageData, $request->validated('url'));
        } catch (Throwable) {
            return null;
        }

        return blank($data['name'] ?? null) ? null : $data;
    }
}
