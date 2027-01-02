<?php

namespace App\Support;

use JsonException;

/**
 * The recipe part of a shared page's structured data, ready to send to the server as
 * `page_data`. Safari reads every application/ld+json script on the page; only the documents
 * holding a schema.org Recipe go to the server, whole, so fields such as `image` come along.
 */
class RecipePageData
{
    /** Matches ImportRecipeRequest::MAX_PAGE_DATA on the server. */
    public const MAX_LENGTH = 200_000;

    private const MAX_DEPTH = 32;

    /**
     * @param  list<string>|null  $structuredData  the page's application/ld+json texts
     */
    public static function from(?array $structuredData): ?string
    {
        $documents = [];

        foreach ($structuredData ?? [] as $text) {
            if (! is_string($text) || strlen($text) > self::MAX_LENGTH) {
                continue;
            }

            try {
                $document = json_decode($text, true, self::MAX_DEPTH, JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                continue;
            }

            if (is_array($document) && self::holdsRecipe($document)) {
                $documents[] = $document;
            }
        }

        if ($documents === []) {
            return null;
        }

        $json = json_encode($documents, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

        return $json === false || mb_strlen($json) > self::MAX_LENGTH ? null : $json;
    }

    /**
     * @param  array<mixed>  $data
     */
    private static function holdsRecipe(array $data): bool
    {
        $type = $data['@type'] ?? null;

        if ($type === 'Recipe' || (is_array($type) && in_array('Recipe', $type, true))) {
            return true;
        }

        $children = $data['@graph'] ?? (array_is_list($data) ? $data : []);

        foreach (is_array($children) ? $children : [] as $child) {
            if (is_array($child) && self::holdsRecipe($child)) {
                return true;
            }
        }

        return false;
    }
}
