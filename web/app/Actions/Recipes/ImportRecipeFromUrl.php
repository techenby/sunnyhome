<?php

declare(strict_types=1);

namespace App\Actions\Recipes;

use App\Support\PublicHttp;
use Carbon\CarbonInterval;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;
use Throwable;

class ImportRecipeFromUrl
{
    /** The longest text a recipe can be saved with, matching StoreRecipeRequest and the mobile form. */
    private const array SAVE_LIMITS = ['description' => 20_000, 'ingredients' => 20_000, 'instructions' => 20_000, 'nutrition' => 5_000];

    public function handle(string $url): array
    {
        try {
            $response = resolve(PublicHttp::class)->get($url, [
                'User-Agent' => 'Mozilla/5.0 (compatible; RecipeImporter/1.0)',
            ]);
        } catch (ConnectionException $exception) {
            throw new RecipePageUnavailable('Failed to fetch the URL. Please check the URL and try again.', previous: $exception);
        }

        throw_unless($response->successful(), RecipePageUnavailable::class, 'Failed to fetch the URL. Please check the URL and try again.');

        return $this->fromStructuredData($this->extractStructuredData($response->body()), $url);
    }

    /**
     * Map a page's application/ld+json documents to recipe fields, as if read from $url.
     *
     * @param  list<mixed>  $documents
     * @return array<string, mixed>
     */
    public function fromStructuredData(array $documents, string $url): array
    {
        $recipes = collect($documents)
            ->filter(fn ($item) => is_array($item)) // filters out null
            ->flatMap(fn (array $data): array => $this->findRecipesInData($data));

        // The first recipe with a name, so a nameless one doesn't hide the recipe after it.
        $recipe = $recipes->first(fn (array $recipe): bool => filled($this->limit($recipe['name'] ?? null, 255))) ?? $recipes->first();

        throw_unless($recipe, RuntimeException::class, 'No recipe data found on this page.');

        return $this->withinSaveLimits($this->mapToFormFields($recipe, $url));
    }

    /**
     * Trim text fields to what a recipe can be saved with, keeping whole lines of lists.
     *
     * @param  array<string, mixed>  $fields
     * @return array<string, mixed>
     */
    private function withinSaveLimits(array $fields): array
    {
        foreach (self::SAVE_LIMITS as $field => $max) {
            $value = $fields[$field] ?? null;

            if (! is_string($value) || mb_strlen($value) <= $max) {
                continue;
            }

            if ($field === 'description') {
                $fields[$field] = trim(mb_substr($value, 0, $max));

                continue;
            }

            $kept = [];
            $length = -1;

            foreach (explode("\n", $value) as $line) {
                if ($length + 1 + mb_strlen($line) > $max) {
                    break;
                }

                $kept[] = $line;
                $length += 1 + mb_strlen($line);
            }

            $fields[$field] = $kept === [] ? trim(mb_substr($value, 0, $max)) : implode("\n", $kept);
        }

        return $fields;
    }

    /**
     * Convert an ISO 8601 duration (e.g., PT1H30M) to a human-readable string.
     */
    public function formatDuration(string $duration): string
    {
        try {
            return CarbonInterval::make($duration)->forHumans(['short' => true]);
        } catch (Throwable) {
            return $duration;
        }
    }

    /** @return list<mixed> */
    private function extractStructuredData(string $html): array
    {
        preg_match_all('/<script[^>]*type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/si', $html, $matches);

        return array_map(fn (string $json): mixed => json_decode(trim($json), true), $matches[1]);
    }

    /**
     * Every Recipe in a JSON-LD document, in page order.
     *
     * @param  array<string, mixed>  $data
     * @return list<array<string, mixed>>
     */
    private function findRecipesInData(array $data): array
    {
        $type = $data['@type'] ?? null;

        if ($type === 'Recipe' || (is_array($type) && in_array('Recipe', $type))) {
            return [$data];
        }

        $children = $data['@graph'] ?? (array_is_list($data) ? $data : []);
        $recipes = [];

        foreach (is_array($children) ? $children : [] as $child) {
            if (is_array($child)) { // guards against a type error
                array_push($recipes, ...$this->findRecipesInData($child));
            }
        }

        return $recipes;
    }

    /**
     * @param  array<string, mixed>  $recipe
     * @return array<string, mixed>
     */
    private function mapToFormFields(array $recipe, string $url): array
    {
        return [
            'name' => $this->limit($recipe['name'] ?? null, 255),
            'source' => collect([$recipe['url'] ?? null, $url])->first(fn (mixed $source): bool => is_string($source) && mb_strlen($source) <= 500),
            'tags' => $this->extractTags($recipe),
            'servings' => isset($recipe['recipeYield']) ? $this->limit($this->normalizeYield($recipe['recipeYield']), 50) : null,
            'prep_time' => isset($recipe['prepTime']) ? $this->limit($this->formatDuration($recipe['prepTime']), 50) : null,
            'cook_time' => isset($recipe['cookTime']) ? $this->limit($this->formatDuration($recipe['cookTime']), 50) : null,
            'total_time' => isset($recipe['totalTime']) ? $this->limit($this->formatDuration($recipe['totalTime']), 50) : null,
            'description' => isset($recipe['description']) ? strip_tags((string) $recipe['description']) : null,
            'ingredients' => isset($recipe['recipeIngredient']) ? $this->formatIngredients($recipe['recipeIngredient']) : null,
            'instructions' => isset($recipe['recipeInstructions']) ? $this->formatInstructions($recipe['recipeInstructions']) : null,
            'nutrition' => isset($recipe['nutrition']) ? $this->formatNutrition($recipe['nutrition']) : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $recipe
     * @return string[]
     */
    private function extractTags(array $recipe): array
    {
        $knownTags = [
            'Breakfast', 'Lunch', 'Dinner', 'Dessert', 'Meal',
            'Gluten Free', 'Dairy Free', 'Diabetes-Friendly',
            'Vegetarian', 'Vegan', 'Overnight', 'Slow Cooker',
        ];

        $candidates = collect();

        if (isset($recipe['recipeCategory'])) {
            $candidates = $candidates->merge((array) $recipe['recipeCategory']);
        }

        if (isset($recipe['keywords'])) {
            $keywords = is_string($recipe['keywords'])
                ? explode(',', $recipe['keywords'])
                : (array) $recipe['keywords'];
            $candidates = $candidates->merge($keywords);
        }

        $knownTagsLower = collect($knownTags)->mapWithKeys(fn (string $tag) => [mb_strtolower($tag) => $tag]);

        return $candidates
            ->map(fn (string $value) => trim($value))
            ->filter()
            ->map(fn (string $candidate) => $knownTagsLower->get(mb_strtolower($candidate)))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function limit(mixed $value, int $length): ?string
    {
        return is_scalar($value) ? trim(mb_substr(trim((string) $value), 0, $length)) : null;
    }

    private function normalizeYield(mixed $yield): string
    {
        if (is_array($yield)) {
            return (string) ($yield[0] ?? '');
        }

        return (string) $yield;
    }

    private function formatIngredients(array $ingredients): string
    {
        return collect($ingredients)
            ->map(fn (mixed $item): string => $this->clean($item))
            ->filter()
            ->implode("\n");
    }

    private function formatInstructions(array $instructions): string
    {
        $lines = [];

        foreach ($instructions as $instruction) {
            if (! is_array($instruction)) {
                $lines[] = $this->clean($instruction);

                continue;
            }

            if (($instruction['@type'] ?? '') !== 'HowToSection') {
                $lines[] = $this->clean($instruction['text'] ?? $instruction['name'] ?? '');

                continue;
            }

            $section = $this->clean($instruction['name'] ?? '');
            $lines[] = $section === '' ? '' : "# {$section}";

            foreach ((array) ($instruction['itemListElement'] ?? []) as $step) {
                $lines[] = $this->clean(is_array($step) ? ($step['text'] ?? $step['name'] ?? '') : $step);
            }
        }

        return implode("\n", array_filter($lines));
    }

    private function clean(mixed $text): string
    {
        if (! is_scalar($text)) {
            return '';
        }

        $text = html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text) ?? '');
    }

    /** @param  array<string, mixed>  $nutrition */
    private function formatNutrition(array $nutrition): string
    {
        $labels = [
            'calories' => 'Calories',
            'fatContent' => 'Fat',
            'saturatedFatContent' => 'Saturated Fat',
            'unsaturatedFatContent' => 'Unsaturated Fat',
            'transFatContent' => 'Trans Fat',
            'carbohydrateContent' => 'Carbohydrates',
            'sugarContent' => 'Sugar',
            'fiberContent' => 'Fiber',
            'proteinContent' => 'Protein',
            'cholesterolContent' => 'Cholesterol',
            'sodiumContent' => 'Sodium',
            'servingSize' => 'Serving Size',
        ];

        $parts = [];

        foreach ($labels as $key => $label) {
            if (isset($nutrition[$key]) && $nutrition[$key] !== '') {
                $parts[] = "{$label}: {$nutrition[$key]}";
            }
        }

        return implode("\n", $parts);
    }
}
