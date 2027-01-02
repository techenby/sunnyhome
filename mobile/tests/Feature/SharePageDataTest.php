<?php

use App\Http\Integrations\Sunny\Requests\PreviewRecipeImportRequest;
use App\Support\RecipePageData;
use FirstlightUI\ShareReceiver\Facades\ShareReceiver;
use Illuminate\Support\Facades\File;
use Native\Mobile\Testing\Native;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;

const SHARED_PIE_URL = 'https://www.allrecipes.com/recipe/12682/apple-pie-by-grandma-ople/';

function sharedPieRecipe(array $overrides = []): array
{
    return ['@context' => 'https://schema.org', '@type' => 'Recipe', 'name' => 'Apple Pie by Grandma Ople', 'image' => ['https://www.allrecipes.com/pie.jpg'], ...$overrides];
}

/**
 * A share the way Safari's extension writes it: the link, plus the pages it read.
 *
 * @param  list<array<string, mixed>>  $pages
 * @param  list<array<string, mixed>>|null  $items
 */
function receiveSharedPage(array $pages, ?array $items = null): void
{
    $id = '1765630000000-00000001';
    mkdir(test()->inbox.'/'.$id);

    file_put_contents(test()->inbox.'/'.$id.'/share.json', json_encode([
        'version' => 1, 'id' => $id, 'receivedAt' => 1765630000000, 'platform' => 'ios', 'skipped' => 0,
        'items' => $items ?? [['kind' => 'url', 'url' => SHARED_PIE_URL, 'title' => 'Apple Pie']],
        'pages' => $pages,
    ]));
}

function pageOf(string $url, array ...$documents): array
{
    return ['url' => $url, 'title' => 'Apple Pie', 'structuredData' => array_map(fn (array $document): string => json_encode($document), $documents)];
}

function sentPageData(): mixed
{
    $sent = null;

    Saloon::assertSent(function (PreviewRecipeImportRequest $request) use (&$sent): bool {
        $sent = $request->body()->all();

        return $sent['url'] === SHARED_PIE_URL;
    });

    return isset($sent['page_data']) ? json_decode($sent['page_data'], true) : null;
}

beforeEach(function (): void {
    seedSunnyData();
    Native::fakeBridge()->respondTo('SecureStorage.Get', ['value' => 'test-token']);

    $this->inbox = sys_get_temp_dir().'/sunny-pages-'.bin2hex(random_bytes(4));
    mkdir($this->inbox);
    ShareReceiver::useInboxPath($this->inbox);
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make(['data' => [
        'name' => 'Apple Pie by Grandma Ople', 'source' => SHARED_PIE_URL, 'tags' => [], 'servings' => '8',
        'prep_time' => null, 'cook_time' => null, 'total_time' => null, 'description' => null,
        'ingredients' => '8 apples', 'instructions' => 'Bake it.', 'nutrition' => null,
    ]])]);
});

afterEach(function (): void {
    File::deleteDirectory($this->inbox);
    ShareReceiver::useInboxPath(null);
});

it('sends the recipe Safari read from the page along with the link', function (): void {
    $graph = ['@context' => 'https://schema.org', '@graph' => [sharedPieRecipe()]];
    receiveSharedPage([pageOf(SHARED_PIE_URL, ['@type' => 'WebSite', 'name' => 'Allrecipes'], $graph)]);

    Native::visit('/recipes/create')->assertSet('name', 'Apple Pie by Grandma Ople');

    expect(sentPageData())->toBe([$graph]);
});

it('pairs the page with its link whatever order Safari handed them over in', function (array $pages): void {
    receiveSharedPage($pages);

    Native::visit('/recipes/create');

    expect(sentPageData())->toBe([sharedPieRecipe()]);
})->with([
    'the link’s page first' => [[pageOf(SHARED_PIE_URL.'#reviews', sharedPieRecipe()), pageOf('https://www.allrecipes.com/other/', sharedPieRecipe(['name' => 'Other']))]],
    'the link’s page last' => [[pageOf('https://www.allrecipes.com/other/', sharedPieRecipe(['name' => 'Other'])), pageOf('HTTPS://WWW.ALLRECIPES.COM/recipe/12682/apple-pie-by-grandma-ople/', sharedPieRecipe())]],
]);

it('sends the link alone when no page can be paired with it', function (array $pages): void {
    receiveSharedPage($pages);

    Native::visit('/recipes/create')->assertSet('name', 'Apple Pie by Grandma Ople');

    expect(sentPageData())->toBeNull();
})->with([
    'a page at another address' => [[pageOf('https://www.allrecipes.com/recipe/99999/another-pie/', sharedPieRecipe())]],
    'a page without a web address' => [[pageOf('javascript:alert(1)', sharedPieRecipe()), ['structuredData' => [json_encode(sharedPieRecipe())]]]],
    'two pages at its address that disagree' => [[pageOf(SHARED_PIE_URL, sharedPieRecipe()), pageOf(SHARED_PIE_URL, sharedPieRecipe(['name' => 'Impostor Pie']))]],
    'no recipe on the page' => [[pageOf(SHARED_PIE_URL, ['@type' => 'WebSite', 'name' => 'Allrecipes'])]],
    'too much data' => [[pageOf(SHARED_PIE_URL, sharedPieRecipe(['description' => str_repeat('a', RecipePageData::MAX_LENGTH)]))]],
    'nothing read' => [[]],
]);

it('sends the link alone when a browser only shares the link', function (): void {
    receiveSharedPage([]);

    Native::visit('/recipes/create');

    Saloon::assertSent(fn (PreviewRecipeImportRequest $request): bool => $request->body()->all() === ['url' => SHARED_PIE_URL]);
});

it('sends the page data again when an interrupted import starts over', function (): void {
    receiveSharedPage([pageOf(SHARED_PIE_URL, sharedPieRecipe())]);

    Native::visit('/recipes/create')
        ->assertSet('name', 'Apple Pie by Grandma Ople')
        ->set('importing', true)
        ->call('onResume')
        ->assertSet('importing', false);

    Saloon::assertSentCount(2);
    Saloon::assertNotSent(fn (PreviewRecipeImportRequest $request): bool => ! isset($request->body()->all()['page_data']));
});

it('drops the page data once they change the link', function (): void {
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make(['errors' => ['url' => ['No recipe']]], 422)]);
    receiveSharedPage([pageOf(SHARED_PIE_URL, sharedPieRecipe())]);

    Native::visit('/recipes/create')
        ->input('recipe-source', 'https://example.com/another-recipe')
        ->tap('recipe-import');

    Saloon::assertSent(fn (PreviewRecipeImportRequest $request): bool => $request->body()->all() === ['url' => 'https://example.com/another-recipe']);
});

it('keeps what it reads from a shared page within the extension’s caps', function (): void {
    $pages = [
        ...array_fill(0, 10, pageOf('https://example.com/filler/', sharedPieRecipe())),
        ['url' => SHARED_PIE_URL, 'structuredData' => [json_encode(sharedPieRecipe())]],
    ];
    receiveSharedPage($pages, [['kind' => 'url', 'url' => SHARED_PIE_URL, 'title' => str_repeat('t', 600_000)]]);

    $link = ShareReceiver::pending()[0]->urls()[0];

    expect(mb_strlen($link->title))->toBe(500)
        ->and($link->structuredData)->toBeNull();

    ShareReceiver::delete(ShareReceiver::pending()[0]->id);
    receiveSharedPage([[
        'url' => SHARED_PIE_URL,
        'structuredData' => [...array_fill(0, 30, ''), ...array_map(fn (int $n): string => json_encode(sharedPieRecipe(['name' => "Pie {$n}"])), range(1, 25))],
    ]]);

    expect(ShareReceiver::pending()[0]->urls()[0]->structuredData)->toHaveCount(20)
        ->and(json_decode(ShareReceiver::pending()[0]->urls()[0]->structuredData[19], true)['name'])->toBe('Pie 20');
});

it('counts the payload as the server does: characters, and depth with the list around it', function (): void {
    $chain = ['end' => true];

    for ($level = 1; $level < RecipePageData::MAX_DEPTH - 3; $level++) {
        $chain = ['next' => $chain];
    }

    $deepest = json_encode(sharedPieRecipe(['extra' => $chain]));
    $tooDeep = json_encode(sharedPieRecipe(['extra' => ['next' => $chain]]));
    // A payload 10 characters under the limit, but far over it in bytes.
    $room = RecipePageData::MAX_LENGTH - mb_strlen(json_encode([sharedPieRecipe(['description' => ''])], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) - 10;
    $wide = json_encode(sharedPieRecipe(['description' => str_repeat('é', $room)]), JSON_UNESCAPED_UNICODE);

    $payload = RecipePageData::from([$deepest]);

    expect(json_decode($payload, true, RecipePageData::MAX_DEPTH))->not->toBeNull()
        ->and(RecipePageData::from([$tooDeep]))->toBeNull()
        ->and(strlen($wide))->toBeGreaterThan(RecipePageData::MAX_LENGTH)
        ->and(mb_strlen(RecipePageData::from([$wide])))->toBe(RecipePageData::MAX_LENGTH - 10)
        ->and(RecipePageData::from([$wide, json_encode(sharedPieRecipe(['name' => 'Second']))]))->toBe(RecipePageData::from([$wide]));
});
