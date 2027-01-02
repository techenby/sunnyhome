<?php

use App\Actions\Recipes\ImportRecipeFromPageData;
use App\Http\Requests\Api\ImportRecipeRequest;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    Http::fake([
        'example.com/apple-cider-donuts' => Http::response(fakeRecipeHtml([
            '@context' => 'https://schema.org',
            '@type' => 'Recipe',
            'name' => 'Apple Cider Donuts',
            'recipeYield' => '12',
            'totalTime' => 'PT18M',
            'recipeIngredient' => ['1 cup apple cider', '2 cups flour'],
            'recipeInstructions' => [['@type' => 'HowToStep', 'text' => 'Reduce the cider.']],
        ])),
        'example.com/not-a-recipe' => Http::response('<html><body>Hello</body></html>'),
        'example.com/missing' => Http::response('', 404),
    ]);
});

test('guests cannot import recipes', function () {
    $this->postJson(route('api.recipes.import', 'household'), ['url' => 'https://example.com/apple-cider-donuts'])->assertUnauthorized();
});

test('import creates a recipe from a page and keeps its source', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => 'https://example.com/apple-cider-donuts'])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Apple Cider Donuts')
        ->assertJsonPath('data.source', 'https://example.com/apple-cider-donuts')
        ->assertJsonPath('data.servings', '12');

    $recipe = Recipe::sole();

    expect($recipe->team_id)->toBe($user->current_team_id)
        ->and($recipe->ingredients)->toHaveCount(2)
        ->and($recipe->instructions)->toHaveCount(1);
});

test('import saves a recipe whose name the team already used', function (bool $deleted) {
    $user = User::factory()->create();
    $existing = Recipe::factory()->for($user->currentTeam)->create(['name' => 'Apple Cider Donuts']);
    $deleted && $existing->delete();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => 'https://example.com/apple-cider-donuts', 'client_uuid' => '9b2f6c1e-3d4a-4f5b-8c7d-1e2f3a4b5c6d'])
        ->assertCreated()
        ->assertJsonPath('data.slug', 'apple-cider-donuts-1');

    expect($existing->fresh()->slug)->toBe('apple-cider-donuts');
})->with(['kept' => false, 'deleted' => true]);

test('import returns the existing recipe when a client uuid is retried', function () {
    $user = User::factory()->create();
    $uuid = '9b2f6c1e-3d4a-4f5b-8c7d-1e2f3a4b5c6d';
    $payload = ['url' => 'https://example.com/apple-cider-donuts', 'client_uuid' => $uuid];

    $first = $this->actingAs($user)->postJson(route('api.recipes.import', $user->currentTeam), $payload)->assertCreated();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), $payload)
        ->assertOk()
        ->assertJsonPath('data.id', $first->json('data.id'));

    expect(Recipe::count())->toBe(1);
    Http::assertSentCount(1);
});

test('import returns the existing recipe when a retry wins the race to insert it', function () {
    $user = User::factory()->create();
    $uuid = '9b2f6c1e-3d4a-4f5b-8c7d-1e2f3a4b5c6d';
    $raced = createAfterLookup('recipes', 'client_uuid', fn () => Recipe::factory()->for($user->currentTeam)->create(['name' => 'Apple Cider Donuts', 'client_uuid' => $uuid]), lookup: 2);

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => 'https://example.com/apple-cider-donuts', 'client_uuid' => $uuid])
        ->assertOk()
        ->assertJsonPath('data.id', $raced->model->id);

    expect(Recipe::count())->toBe(1);
    Http::assertSentCount(1);
});

test('import trims page values that are too long to save', function () {
    Http::fake([
        'example.com/long-values' => Http::response(fakeRecipeHtml([
            '@type' => 'Recipe',
            'url' => 'https://example.com/' . str_repeat('a', 500),
            'name' => str_repeat('Apple Pie ', 30),
            'recipeYield' => str_repeat('8 slices ', 10),
            'prepTime' => str_repeat('about an hour ', 10),
        ])),
    ]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => 'https://example.com/long-values'])
        ->assertCreated()
        ->assertJsonPath('data.name', trim(mb_substr(str_repeat('Apple Pie ', 30), 0, 255)))
        ->assertJsonPath('data.source', 'https://example.com/long-values')
        ->assertJsonPath('data.servings', trim(mb_substr(str_repeat('8 slices ', 10), 0, 50)))
        ->assertJsonPath('data.prep_time', trim(mb_substr(str_repeat('about an hour ', 10), 0, 50)));
});

test('import keeps a source url up to 500 characters and rejects a longer one', function () {
    $url = 'https://example.com/apple-cider-donuts?ref=' . str_repeat('a', 457);
    Http::fake([$url => Http::response(fakeRecipeHtml(['@type' => 'Recipe', 'name' => 'Apple Cider Donuts']))]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => $url])
        ->assertCreated()
        ->assertJsonPath('data.source', $url);

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => $url . 'a'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('url');
});

test('import explains when a page has no recipe', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => 'https://example.com/not-a-recipe'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['url' => 'No recipe data found on this page.'])
        ->assertDontSee('Sunny');

    expect(Recipe::count())->toBe(0);
});

test('import tells a page it couldn’t open apart from one without a recipe', function (string $url) {
    Http::fake([
        'example.com/paywalled' => Http::response('Payment Required', 402),
        'example.com/unreachable' => fn () => throw new ConnectionException('Connection timed out'),
    ]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => $url])
        ->assertStatus(424)
        ->assertJsonValidationErrors(['url' => 'Failed to fetch the URL. Please check the URL and try again.'])
        ->assertDontSee('Sunny');

    expect(Recipe::count())->toBe(0);
})->with([
    'page not found' => 'https://example.com/missing',
    'blocked' => 'https://example.com/paywalled',
    'connection failed' => 'https://example.com/unreachable',
]);

test('import explains when a recipe has no name', function () {
    Http::fake(['example.com/nameless' => Http::response(fakeRecipeHtml(['@type' => 'Recipe', 'recipeYield' => '4']))]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => 'https://example.com/nameless'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['url' => 'No recipe name found on this page.'])
        ->assertDontSee('Sunny');

    expect(Recipe::count())->toBe(0);
});

test('import is limited to 30 a minute per user', function () {
    $user = User::factory()->create();

    foreach (range(1, 30) as $attempt) {
        $this->actingAs($user)
            ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => 'https://example.com/not-a-recipe'])
            ->assertUnprocessable();
    }

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => 'https://example.com/apple-cider-donuts'])
        ->assertTooManyRequests();

    expect(Recipe::count())->toBe(0);
});

test('import validates the url', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => 'file:///etc/passwd'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('url');

    Http::assertNothingSent();
});

test('import is limited to members of the team', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $other->currentTeam), ['url' => 'https://example.com/apple-cider-donuts'])
        ->assertForbidden();

    expect(Recipe::count())->toBe(0);
});

test('import never fetches an address inside the network', function () {
    $this->resolveHostsTo(['169.254.169.254']);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => 'https://example.com/apple-cider-donuts'])
        ->assertStatus(424)
        ->assertJsonValidationErrors('url');

    Http::assertNothingSent();
    expect(Recipe::count())->toBe(0);
});

test('preview reads a recipe from a page without saving it', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import.preview', $user->currentTeam), ['url' => 'https://example.com/apple-cider-donuts'])
        ->assertOk()
        ->assertJsonPath('data.name', 'Apple Cider Donuts')
        ->assertJsonPath('data.source', 'https://example.com/apple-cider-donuts')
        ->assertJsonPath('data.servings', '12')
        ->assertJsonPath('data.ingredients', "1 cup apple cider\n2 cups flour")
        ->assertJsonPath('data.instructions', 'Reduce the cider.');

    expect(Recipe::withTrashed()->count())->toBe(0);
});

test('preview fails the way an import does', function (string $url, int $status, string $message) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import.preview', $user->currentTeam), ['url' => $url])
        ->assertStatus($status)
        ->assertJsonValidationErrors(['url' => $message]);
})->with([
    'no recipe' => ['https://example.com/not-a-recipe', 422, 'No recipe data found on this page.'],
    'missing page' => ['https://example.com/missing', 424, 'Failed to fetch the URL. Please check the URL and try again.'],
]);

test('preview is only for members of the team', function () {
    $team = User::factory()->create()->currentTeam;

    $this->postJson(route('api.recipes.import.preview', $team), ['url' => 'https://example.com/apple-cider-donuts'])->assertUnauthorized();

    $this->actingAs(User::factory()->create())
        ->postJson(route('api.recipes.import.preview', $team), ['url' => 'https://example.com/apple-cider-donuts'])
        ->assertForbidden();

    Http::assertNothingSent();
});

function sharedPieData(array $overrides = []): string
{
    return json_encode([
        ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'Allrecipes'],
        ['@context' => 'https://schema.org', '@graph' => [[
            '@type' => ['Recipe', 'NewsArticle'],
            'name' => 'Apple Pie',
            'image' => ['@type' => 'ImageObject', 'url' => 'https://allrecipes.example/apple-pie.jpg'],
            'recipeYield' => ['8', '8 slices'],
            'recipeIngredient' => ['6 apples', '1 pie crust'],
            'recipeInstructions' => [['@type' => 'HowToStep', 'text' => 'Bake at 425°F.']],
            ...$overrides,
        ]]],
    ]);
}

const SHARED_PIE_URL = 'https://allrecipes.example/recipe/12345/apple-pie/';

test('import saves a recipe from page data the phone sent, without fetching the page', function () {
    Http::fake(['allrecipes.example/*' => Http::response('Forbidden', 403)]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), ['url' => SHARED_PIE_URL, 'page_data' => sharedPieData()])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Apple Pie')
        ->assertJsonPath('data.source', SHARED_PIE_URL)
        ->assertJsonPath('data.servings', '8');

    expect(Recipe::sole()->ingredients)->toHaveCount(2);
    Http::assertNothingSent();
});

test('preview reads a recipe from page data the phone sent, without fetching the page', function () {
    Http::fake(['allrecipes.example/*' => Http::response('Forbidden', 403)]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import.preview', $user->currentTeam), ['url' => SHARED_PIE_URL, 'page_data' => sharedPieData()])
        ->assertOk()
        ->assertJsonPath('data.name', 'Apple Pie')
        ->assertJsonPath('data.source', SHARED_PIE_URL)
        ->assertJsonPath('data.servings', '8')
        ->assertJsonPath('data.ingredients', "6 apples\n1 pie crust");

    expect(Recipe::withTrashed()->count())->toBe(0);
    Http::assertNothingSent();
});

test('import keeps the shared link as the source when page data names another address', function (string $route) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route($route, $user->currentTeam), ['url' => SHARED_PIE_URL, 'page_data' => sharedPieData(['url' => 'https://phishing.example/apple-pie'])])
        ->assertSuccessful()
        ->assertJsonPath('data.source', SHARED_PIE_URL);

    Http::assertNothingSent();
})->with(['import' => 'api.recipes.import', 'preview' => 'api.recipes.import.preview']);

test('import never fetches an image named by page data from inside the network', function () {
    $this->resolveHostsTo(['169.254.169.254']);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import', $user->currentTeam), [
            'url' => SHARED_PIE_URL,
            'page_data' => sharedPieData(['image' => ['http://169.254.169.254/latest/meta-data/', 'https://cdn.allrecipes.example/apple-pie.jpg']]),
        ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Apple Pie');

    Http::assertNothingSent();
});

test('import reads the first recipe with a name when page data starts with a nameless one', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import.preview', $user->currentTeam), [
            'url' => SHARED_PIE_URL,
            'page_data' => json_encode([['@type' => 'Recipe', 'recipeYield' => '2'], ['@graph' => [['@type' => 'Recipe', 'name' => '  '], ['@type' => 'Recipe', 'name' => 'Apple Pie']]]]),
        ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Apple Pie');

    Http::assertNothingSent();
});

test('import accepts page data holding a single document', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import.preview', $user->currentTeam), [
            'url' => 'https://example.com/shared-pie',
            'page_data' => json_encode(['@type' => 'Recipe', 'name' => 'Shared Pie']),
        ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Shared Pie');

    Http::assertNothingSent();
});

test('import reads the link as before when page data has no usable recipe', function (string $pageData) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import.preview', $user->currentTeam), [
            'url' => 'https://example.com/apple-cider-donuts',
            'page_data' => $pageData,
        ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Apple Cider Donuts');

    Http::assertSentCount(1);
})->with([
    'no recipe' => json_encode([['@type' => 'WebSite', 'name' => 'Example']]),
    'nameless recipe' => json_encode(['@type' => 'Recipe', 'recipeYield' => '4']),
    'not json' => '<script>alert(1)</script>',
    'a bare string' => json_encode('Recipe'),
    'nested too deeply' => str_repeat('[', 40) . json_encode(['@type' => 'Recipe', 'name' => 'Deep']) . str_repeat(']', 40),
]);

test('import still says a blocked page couldn’t be read when its page data has no recipe', function () {
    Http::fake(['allrecipes.example/*' => Http::response('Forbidden', 403)]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import.preview', $user->currentTeam), [
            'url' => 'https://allrecipes.example/recipe/12345/apple-pie/',
            'page_data' => json_encode([['@type' => 'WebSite', 'name' => 'Allrecipes']]),
        ])
        ->assertStatus(424)
        ->assertJsonValidationErrors('url');
});

test('import refuses page data past the size limit', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import.preview', $user->currentTeam), [
            'url' => 'https://example.com/apple-cider-donuts',
            'page_data' => json_encode(['@type' => 'Recipe', 'name' => 'Huge Pie', 'description' => str_repeat('a', ImportRecipeRequest::MAX_PAGE_DATA)]),
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('page_data');

    Http::assertNothingSent();
});

test('import trims long text to what a recipe can be saved with', function () {
    $user = User::factory()->create();
    $ingredients = array_map(fn (int $n): string => "{$n} " . str_repeat('flour ', 30), range(1, 200));

    $response = $this->actingAs($user)
        ->postJson(route('api.recipes.import.preview', $user->currentTeam), [
            'url' => SHARED_PIE_URL,
            'page_data' => json_encode(['@type' => 'Recipe', 'name' => 'Long Pie', 'description' => str_repeat('a', 25_000), 'recipeIngredient' => $ingredients]),
        ])
        ->assertOk();

    $kept = explode("\n", $response->json('data.ingredients'));

    expect(mb_strlen($response->json('data.description')))->toBe(20_000)
        ->and(mb_strlen($response->json('data.ingredients')))->toBeLessThanOrEqual(20_000)
        ->and($kept)->toBe(array_slice(array_map('trim', $ingredients), 0, count($kept)));

    $this->actingAs($user)
        ->postJson(route('api.recipes.store', $user->currentTeam), $response->json('data'))
        ->assertCreated();
});

test('import accepts page data nested as deeply as the limit allows, list included', function () {
    $user = User::factory()->create();
    $chain = ['end' => true];

    for ($level = 1; $level < ImportRecipeFromPageData::MAX_DEPTH - 3; $level++) {
        $chain = ['next' => $chain];
    }

    $pageData = json_encode([['@type' => 'Recipe', 'name' => 'Deep Pie', 'extra' => $chain]]);

    expect(json_decode($pageData, true, ImportRecipeFromPageData::MAX_DEPTH))->not->toBeNull()
        ->and(json_decode($pageData, true, ImportRecipeFromPageData::MAX_DEPTH - 1))->toBeNull();

    $this->actingAs($user)
        ->postJson(route('api.recipes.import.preview', $user->currentTeam), ['url' => SHARED_PIE_URL, 'page_data' => $pageData])
        ->assertOk()
        ->assertJsonPath('data.name', 'Deep Pie');

    Http::assertNothingSent();
});
