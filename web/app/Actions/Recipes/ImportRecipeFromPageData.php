<?php

declare(strict_types=1);

namespace App\Actions\Recipes;

use JsonException;
use RuntimeException;

/**
 * Reads a recipe from the structured data of a page someone's browser already loaded, for
 * sites that refuse our own fetch. The data comes from the phone, so it is treated like any
 * other input: its size is capped by the request, it is decoded with a depth limit, and it is
 * only mapped, never followed.
 */
class ImportRecipeFromPageData
{
    /** How deeply the page's JSON may nest. Recipe schema needs well under this. */
    private const int MAX_DEPTH = 32;

    public function __construct(private readonly ImportRecipeFromUrl $import) {}

    /**
     * @param  string  $pageData  one application/ld+json document, or a JSON list of them
     * @param  string  $url  the page the data came from, kept as the recipe's source
     * @return array<string, mixed>
     */
    public function handle(string $pageData, string $url): array
    {
        try {
            $decoded = json_decode($pageData, true, self::MAX_DEPTH, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('No recipe data found on this page.', previous: $exception);
        }

        throw_unless(is_array($decoded), RuntimeException::class, 'No recipe data found on this page.');

        return $this->import->fromStructuredData(array_is_list($decoded) ? $decoded : [$decoded], $url);
    }
}
