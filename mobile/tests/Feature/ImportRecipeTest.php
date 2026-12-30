<?php

use App\Http\Integrations\Sunny\Requests\PreviewRecipeImportRequest;
use App\Models\PendingWrite;
use App\Models\Recipe;
use App\NativeComponents\CreateRecipe;
use Native\Mobile\AsyncTask;
use Native\Mobile\Testing\Native;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Laravel\Facades\Saloon;

const PANCAKES_URL = 'https://www.seriouseats.com/buttermilk-pancakes';

function importedRecipe(array $overrides = []): array
{
    return [
        'name' => 'Buttermilk Pancakes', 'source' => PANCAKES_URL, 'tags' => ['Breakfast'],
        'servings' => '4', 'prep_time' => '10 min', 'cook_time' => '15 min', 'total_time' => '25 min',
        'description' => 'Tall, fluffy and tangy.', 'ingredients' => "2 cups flour\n1 egg",
        'instructions' => 'Whisk the flour.', 'nutrition' => null,
        ...$overrides,
    ];
}

function connectionLost(): MockResponse
{
    return MockResponse::make()->throw(fn (PendingRequest $request) => new FatalRequestException(new RuntimeException('Network is unreachable'), $request));
}

beforeEach(function (): void {
    seedSunnyData();
    Native::fakeBridge()->respondTo('SecureStorage.Get', ['value' => 'test-token']);
});

it('offers to import once a link is in Source', function (): void {
    Native::visit('/recipes/create')
        ->assertDontSee('Import this recipe')
        ->input('recipe-source', 'Grandma’s recipe box')
        ->assertDontSee('Import this recipe')
        ->input('recipe-source', PANCAKES_URL)
        ->assertSee('seriouseats.com')
        ->assertSee('/buttermilk-pancakes')
        ->assertSee('This page can be read to fill in the name, ingredients, steps and times for you.')
        ->assertSee('Import this recipe')
        ->assertAccessible();
});

it('fills in the form from the page and saves nothing until they create it', function (): void {
    $recipes = Recipe::count();
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make(['data' => importedRecipe()])]);

    $screen = Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL)
        ->tap('recipe-import')
        ->assertNoNavigation()
        ->assertScreen(CreateRecipe::class)
        ->assertSet('name', 'Buttermilk Pancakes')
        ->assertSet('prepTime', '10 min')
        ->assertSet('tags', ['Breakfast'])
        ->assertSet('ingredients', "2 cups flour\n1 egg")
        ->assertSee('Create recipe')
        ->assertSee('Imported')
        ->assertSee('This was filled in from the page. Look it over, then tap Create recipe to save it.')
        ->assertAccessible();

    Saloon::assertSent(fn (PreviewRecipeImportRequest $request): bool => $request->resolveEndpoint() === '/teams/family/recipes/import/preview'
        && $request->body()->all() === ['url' => PANCAKES_URL]);
    expect(Recipe::count())->toBe($recipes)
        ->and(PendingWrite::count())->toBe(0);

    $screen->tap('recipe-import-dismiss')
        ->assertDontSee('This was filled in from the page.')
        ->assertDontSee('Import this recipe')
        ->tap('create-recipe-submit');

    expect(Recipe::count())->toBe($recipes + 1)
        ->and(Recipe::firstWhere('name', 'Buttermilk Pancakes'))
        ->source->toBe(PANCAKES_URL)
        ->prep_time->toBe('10 min')
        ->ingredients->toHaveCount(2)
        ->and(PendingWrite::count())->toBe(1);
});

it('keeps what they already typed when importing', function (): void {
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make(['data' => importedRecipe()])]);

    Native::visit('/recipes/create')
        ->set('name', 'Sunday pancakes')
        ->set('notes', 'Double it.')
        ->input('recipe-source', PANCAKES_URL)
        ->tap('recipe-import')
        ->assertSet('name', 'Sunday pancakes')
        ->assertSet('notes', 'Double it.')
        ->assertSet('servings', '4');
});

it('swaps one import for another without mixing them', function (): void {
    Saloon::fake([PreviewRecipeImportRequest::class => fn (PendingRequest $request): MockResponse => MockResponse::make(['data' => $request->body()->all()['url'] === PANCAKES_URL
        ? importedRecipe()
        : importedRecipe(['name' => 'Waffles', 'source' => 'https://www.seriouseats.com/waffles', 'description' => null, 'tags' => []])])]);

    Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL)
        ->tap('recipe-import')
        ->set('servings', '8')
        ->input('recipe-source', 'https://www.seriouseats.com/waffles')
        ->tap('recipe-import')
        ->assertSet('name', 'Waffles')
        ->assertSet('description', '')
        ->assertSet('tags', [])
        ->assertSet('servings', '8');
});

it('uses the page’s own address as the source', function (mixed $source, string $expected): void {
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make(['data' => importedRecipe(['source' => $source])])]);

    Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL.'?fbclid=abc')
        ->tap('recipe-import')
        ->assertSet('source', $expected)
        ->assertSee('Imported');
})->with([
    'an address' => [PANCAKES_URL, PANCAKES_URL],
    'something else' => ['/buttermilk-pancakes', PANCAKES_URL.'?fbclid=abc'],
    'nothing' => [null, PANCAKES_URL.'?fbclid=abc'],
]);

it('reads the page in the background while showing progress', function (): void {
    $async = AsyncTask::fake();
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make(['data' => importedRecipe()])]);

    Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL)
        ->tap('recipe-import');

    $async->assertDispatchedTimes(1);

    Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL)
        ->set('importing', true)
        ->assertSee('Reading the recipe from seriouseats.com… this takes a few seconds.')
        ->assertSee('Importing')
        ->assertElement('progress_bar')
        ->assertElement('column', fn (array $node): bool => ($node['ref'] ?? null) === 'create-recipe-submit')
        ->assertMissingElement('pressable', fn (array $node): bool => ($node['ref'] ?? null) === 'create-recipe-submit');
});

it('leaves out the progress bar on iOS, where it only draws a second spinner', function (): void {
    Native::visit('/recipes/create', platform: 'ios')
        ->input('recipe-source', PANCAKES_URL)
        ->set('importing', true)
        ->assertSee('Reading the recipe from seriouseats.com… this takes a few seconds.')
        ->assertMissingElement('progress_bar');
});

it('explains when SunnyHome couldn’t open the page at all', function (): void {
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make(['message' => 'SunnyHome couldn’t open that page.', 'errors' => ['url' => ['SunnyHome couldn’t open that page.']]], 424)]);

    Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL)
        ->tap('recipe-import')
        ->assertSee('Couldn’t open that page')
        ->assertSee('That site didn’t allow the page to be read. Try another link, or fill it in yourself.')
        ->assertDontSee('No recipe on that page')
        ->assertElement('outlined_text_input', fn (array $node): bool => ($node['ref'] ?? null) === 'recipe-source' && ($node['props']['is_error'] ?? false) === true)
        ->assertSee('Change link')
        ->assertSee('Fill it in myself');
});

it('explains when SunnyHome finds no recipe at the link', function (string $url, string $message): void {
    $recipes = Recipe::count();
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make(['message' => 'No recipe', 'errors' => ['url' => ['SunnyHome couldn’t find a recipe at that address.']]], 422)]);

    Native::visit('/recipes/create')
        ->input('recipe-source', $url)
        ->tap('recipe-import')
        ->assertNoNavigation()
        ->assertSee('No recipe on that page')
        ->assertSee($message)
        ->assertElement('outlined_text_input', fn (array $node): bool => ($node['ref'] ?? null) === 'recipe-source' && ($node['props']['is_error'] ?? false) === true)
        ->tap('recipe-import-change-link')
        ->assertSet('source', '')
        ->assertDontSee('No recipe on that page');

    expect(Recipe::count())->toBe($recipes);
})->with([
    'a home page' => ['https://joythebaker.com', 'That looks like a home page. Try the link to the recipe itself, or fill it in yourself.'],
    'another page' => ['https://joythebaker.com/about', 'No recipe was found at that address. Try the link to the recipe itself, or fill it in yourself.'],
]);

it('lets them fill the recipe in by hand instead', function (): void {
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make(['errors' => ['url' => ['No recipe']]], 422)]);

    Native::visit('/recipes/create')
        ->input('recipe-source', 'https://joythebaker.com')
        ->tap('recipe-import')
        ->tap('recipe-import-fill-in')
        ->assertDontSee('No recipe on that page')
        ->assertDontSee('Import this recipe')
        ->assertSet('source', 'https://joythebaker.com')
        ->input('recipe-source', PANCAKES_URL)
        ->assertSee('Import this recipe');
});

it('says it can’t import offline without contacting SunnyHome', function (): void {
    Saloon::fake([]);
    Native::fakeBridge()->respondTo('Network.Status', ['connected' => false, 'type' => 'unknown']);

    Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL)
        ->tap('recipe-import')
        ->assertNoNavigation()
        ->assertSee('You’re offline')
        ->assertSee('Try again when you’re connected.')
        ->assertSet('source', PANCAKES_URL)
        ->assertSee('Try again')
        ->assertSee('Fill it in myself');

    Saloon::assertNothingSent();
    expect(PendingWrite::count())->toBe(0);
});

it('treats a dropped connection as offline', function (): void {
    Saloon::fake([PreviewRecipeImportRequest::class => connectionLost()]);

    Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL)
        ->tap('recipe-import')
        ->assertSee('You’re offline')
        ->assertSet('importing', false);
});

it('imports on a retry after the connection comes back', function (): void {
    $attempts = 0;
    Saloon::fake([PreviewRecipeImportRequest::class => function () use (&$attempts): MockResponse {
        return ++$attempts === 1 ? connectionLost() : MockResponse::make(['data' => importedRecipe()]);
    }]);

    Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL)
        ->tap('recipe-import')
        ->assertSee('You’re offline')
        ->tap('recipe-import-retry')
        ->assertDontSee('You’re offline')
        ->assertSet('name', 'Buttermilk Pancakes');
});

it('ignores another tap while an import is running', function (): void {
    Saloon::fake([]);

    Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL)
        ->set('importing', true)
        ->call('importRecipe')
        ->assertSet('importing', true);

    Saloon::assertNothingSent();
});

it('clears the last problem when the link changes', function (): void {
    Native::fakeBridge()->respondTo('Network.Status', ['connected' => false]);

    Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL)
        ->tap('recipe-import')
        ->assertSee('You’re offline')
        ->input('recipe-source', 'https://www.seriouseats.com/waffles')
        ->assertDontSee('You’re offline');
});

it('explains other failures and offers a retry', function (int $status, string $message): void {
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make([], $status)]);

    Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL)
        ->tap('recipe-import')
        ->assertSee('Couldn’t import')
        ->assertSee($message)
        ->assertSee('Try again');
})->with([
    'rate limited' => [429, 'That’s a lot of imports in a row. Wait a minute and try again.'],
    'server down' => [503, 'The server is unavailable right now. Try again in a moment.'],
]);

it('only offers import on a new recipe', function (): void {
    Native::visit('/recipes/1/edit')
        ->assertSet('source', 'https://www.allrecipes.com/recipe/buttermilk-pancakes/')
        ->assertDontSee('Import this recipe');
});

it('asks them to sign in before importing', function (): void {
    Saloon::fake([]);
    Native::fakeBridge()->respondTo('SecureStorage.Get', ['value' => '']);

    Native::visit('/recipes/create')
        ->input('recipe-source', PANCAKES_URL)
        ->tap('recipe-import')
        ->assertSee('Sign in to import recipes.');

    Saloon::assertNothingSent();
});
