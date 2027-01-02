<?php

use App\Actions\Recipes\ImportRecipeFromPageData;
use App\Actions\Recipes\ImportRecipeFromUrl;
use Illuminate\Support\Facades\Http;

test('reads page data exactly as it reads the same page from its link', function () {
    $url = 'https://example.com/recipes/chocolate-cake';
    $recipe = [
        '@context' => 'https://schema.org',
        '@type' => 'Recipe',
        'name' => 'Chocolate Cake',
        'url' => 'https://example.com/recipes/chocolate-cake',
        'image' => [['@type' => 'ImageObject', 'url' => 'https://cdn.example.com/chocolate-cake.jpg']],
        'description' => 'A <b>rich</b> chocolate cake.',
        'recipeYield' => ['8', '8 slices'],
        'prepTime' => 'PT15M',
        'recipeCategory' => 'Dessert',
        'recipeIngredient' => ['2 cups flour', '1 cup sugar'],
        'recipeInstructions' => [['@type' => 'HowToSection', 'name' => 'Cake', 'itemListElement' => [['@type' => 'HowToStep', 'text' => 'Bake it.']]]],
        'nutrition' => ['@type' => 'NutritionInformation', 'calories' => '350 kcal'],
    ];
    Http::fake([$url => Http::response(fakeRecipeHtml(['@context' => 'https://schema.org', '@graph' => [$recipe]]))]);

    $fromLink = resolve(ImportRecipeFromUrl::class)->handle($url);
    Http::fake(fn () => throw new RuntimeException('Page data must not be fetched.'));

    expect(resolve(ImportRecipeFromPageData::class)->handle(json_encode([['@context' => 'https://schema.org', '@graph' => [$recipe]]]), $url))
        ->toBe($fromLink)
        ->and($fromLink['name'])->toBe('Chocolate Cake');
});

test('refuses page data without a recipe', function (string $pageData) {
    resolve(ImportRecipeFromPageData::class)->handle($pageData, 'https://example.com/cake');
})->with([
    'not json' => 'nope',
    'a number' => '42',
    'no recipe' => json_encode([['@type' => 'WebSite']]),
])->throws(RuntimeException::class, 'No recipe data found on this page.');
