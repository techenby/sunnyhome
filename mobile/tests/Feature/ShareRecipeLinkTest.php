<?php

use App\Http\Integrations\Sunny\Requests\PreviewRecipeImportRequest;
use App\Support\RecipePageData;
use FirstlightUI\ShareReceiver\Events\ShareReceived;
use FirstlightUI\ShareReceiver\Facades\ShareReceiver;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Native\Mobile\AsyncTask;
use Native\Mobile\Testing\Native;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Laravel\Facades\Saloon;

const SHARED_COOKIES_URL = 'https://www.seriouseats.com/the-food-lab-best-chocolate-chip-cookie-recipe';

function sharedCookies(): array
{
    return [
        'name' => 'Chocolate Chip Cookies', 'source' => SHARED_COOKIES_URL, 'tags' => [],
        'servings' => '24', 'prep_time' => '20 min', 'cook_time' => '12 min', 'total_time' => '32 min',
        'description' => null, 'ingredients' => '2 cups flour', 'instructions' => 'Brown the butter.', 'nutrition' => null,
    ];
}

/**
 * @param  list<array<string, mixed>>  $items
 */
function receiveShare(string $id, array $items): void
{
    $path = test()->inbox.'/'.$id;
    mkdir($path);

    file_put_contents($path.'/share.json', json_encode([
        'version' => 1,
        'id' => $id,
        'receivedAt' => (int) substr($id, 0, 13),
        'platform' => 'ios',
        'skipped' => 0,
        'items' => $items,
    ]));
}

beforeEach(function (): void {
    seedSunnyData();
    Native::fakeBridge()->respondTo('SecureStorage.Get', ['value' => 'test-token']);

    $this->inbox = sys_get_temp_dir().'/sunny-shares-'.bin2hex(random_bytes(4));
    mkdir($this->inbox);
    ShareReceiver::useInboxPath($this->inbox);
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make(['data' => sharedCookies()])]);
});

afterEach(function (): void {
    File::deleteDirectory($this->inbox);
    ShareReceiver::useInboxPath(null);
});

it('imports a link shared from Safari as soon as New recipe opens', function (): void {
    receiveShare('1765630000000-00000001', [['kind' => 'url', 'url' => SHARED_COOKIES_URL, 'title' => 'Chocolate chip cookies']]);

    Native::visit('/recipes/create')
        ->assertNoNavigation()
        ->assertSet('name', 'Chocolate Chip Cookies')
        ->assertSee('Create recipe')
        ->assertSee('Look it over, then tap Create recipe to save it.');

    Saloon::assertSent(fn (PreviewRecipeImportRequest $request): bool => $request->body()->all()['url'] === SHARED_COOKIES_URL);
    expect(ShareReceiver::all())->toBe([]);
});

it('takes the newest link when several shares are waiting', function (): void {
    receiveShare('1765630000000-00000001', [['kind' => 'url', 'url' => 'https://example.com/older-recipe']]);
    receiveShare('1765630000500-00000002', [['kind' => 'url', 'url' => SHARED_COOKIES_URL]]);

    Native::visit('/recipes/create')->assertNoNavigation()
        ->assertSet('name', 'Chocolate Chip Cookies');

    Saloon::assertSentCount(1);
    Saloon::assertSent(fn (PreviewRecipeImportRequest $request): bool => $request->body()->all()['url'] === SHARED_COOKIES_URL);
    expect(ShareReceiver::all())->toBe([]);
});

it('picks up a link shared while New recipe is already open', function (): void {
    $screen = Native::visit('/recipes/create')->assertSet('source', '');

    receiveShare('1765630000000-00000001', [['kind' => 'url', 'url' => SHARED_COOKIES_URL]]);

    $screen->emitNative(ShareReceived::class, ['shareId' => '1765630000000-00000001', 'itemCount' => 1])
        ->assertNoNavigation()
        ->assertSet('name', 'Chocolate Chip Cookies');

    Saloon::assertSent(fn (PreviewRecipeImportRequest $request): bool => $request->body()->all()['url'] === SHARED_COOKIES_URL);
});

it('imports into the empty New recipe screen that is already open instead of opening another', function (): void {
    $screen = Native::visit('/recipes/create');

    receiveShare('1765630000000-00000001', [['kind' => 'url', 'url' => SHARED_COOKIES_URL]]);

    $screen->emitNative('__deeplink', ['uri' => '/recipes/create'])
        ->assertNoNavigation()
        ->assertSet('name', 'Chocolate Chip Cookies');

    Saloon::assertSentCount(1);
    expect(ShareReceiver::all())->toBe([]);
});

it('takes another share after the first link failed to import', function (): void {
    Saloon::fake([PreviewRecipeImportRequest::class => fn (PendingRequest $request): MockResponse => $request->body()->all()['url'] === SHARED_COOKIES_URL
        ? MockResponse::make(['data' => sharedCookies()])
        : MockResponse::make(['message' => 'Blocked', 'errors' => ['url' => ['Blocked']]], 424)]);
    receiveShare('1765630000000-00000001', [['kind' => 'url', 'url' => 'https://example.com/blocked']]);

    $screen = Native::visit('/recipes/create')->assertSet('importProblem', 'unreachable');

    receiveShare('1765630000500-00000002', [['kind' => 'url', 'url' => SHARED_COOKIES_URL]]);

    $screen->emitNative('__deeplink', ['uri' => '/recipes/create'])
        ->assertNoNavigation()
        ->assertSet('name', 'Chocolate Chip Cookies');
});

it('keeps a recipe being written and opens the share on top of it', function (string $field, mixed $value): void {
    $screen = Native::visit('/recipes/create')->set($field, $value);

    receiveShare('1765630000000-00000001', [['kind' => 'url', 'url' => SHARED_COOKIES_URL]]);

    $screen->emitNative(ShareReceived::class, ['shareId' => '1765630000000-00000001', 'itemCount' => 1])
        ->assertSet($field, $value);
    Saloon::assertNothingSent();

    $screen->emitNative('__deeplink', ['uri' => '/recipes/create'])
        ->assertNavigatedTo('/recipes/create')
        ->assertSet($field, $value);

    expect(ShareReceiver::pending())->toHaveCount(1);
})->with([
    'name' => ['name', 'Grandma’s stew'],
    'source' => ['source', 'Grandma'],
    'tags' => ['tags', ['Dinner']],
    'photo' => ['photoPath', '/tmp/stew.jpg'],
]);

it('stays on the screen when the link arrives after its share was already picked up', function (): void {
    Native::visit('/recipes/create')
        ->set('importing', true)
        ->emitNative('__deeplink', ['uri' => '/recipes/create'])
        ->assertNoNavigation()
        ->assertSet('importing', true);
});

it('keeps an imported recipe that isn’t saved yet when another is shared', function (): void {
    receiveShare('1765630000000-00000001', [['kind' => 'url', 'url' => SHARED_COOKIES_URL]]);
    $screen = Native::visit('/recipes/create')->assertSet('name', 'Chocolate Chip Cookies');

    receiveShare('1765630000500-00000002', [['kind' => 'url', 'url' => 'https://example.com/second']]);

    $screen->emitNative('__deeplink', ['uri' => '/recipes/create'])
        ->assertNavigatedTo('/recipes/create')
        ->assertSet('name', 'Chocolate Chip Cookies');

    expect(ShareReceiver::pending())->toHaveCount(1);
});

it('opens a second share on top while the first is still importing', function (): void {
    $screen = Native::visit('/recipes/create')->set('importing', true);

    receiveShare('1765630000500-00000002', [['kind' => 'url', 'url' => SHARED_COOKIES_URL]]);

    $screen->emitNative('__deeplink', ['uri' => '/recipes/create'])
        ->assertNavigatedTo('/recipes/create');

    expect(ShareReceiver::pending())->toHaveCount(1);
});

it('starts an interrupted import again when they come back to it', function (): void {
    Native::visit('/recipes/create')
        ->set('source', SHARED_COOKIES_URL)
        ->set('importing', true)
        ->call('onResume')
        ->assertSet('importing', false)
        ->assertSet('name', 'Chocolate Chip Cookies')
        ->assertSee('Look it over, then tap Create recipe to save it.');

    Saloon::assertSentCount(1);
});

it('imports nothing on the way back when no import was running', function (): void {
    Native::visit('/recipes/create')
        ->set('source', SHARED_COOKIES_URL)
        ->call('onResume')
        ->assertSet('name', '');

    Saloon::assertNothingSent();
});

it('shows what happens when a link they chose to fill in themselves is shared again', function (): void {
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make(['errors' => ['url' => ['Blocked']]], 424)]);
    receiveShare('1765630000000-00000001', [['kind' => 'url', 'url' => SHARED_COOKIES_URL]]);
    $screen = Native::visit('/recipes/create')
        ->assertSee('Couldn’t open that page')
        ->tap('recipe-import-fill-in')
        ->assertDontSee('Couldn’t open that page');

    receiveShare('1765630000500-00000002', [['kind' => 'url', 'url' => SHARED_COOKIES_URL]]);

    $screen->emitNative('__deeplink', ['uri' => '/recipes/create'])
        ->assertSee('Couldn’t open that page');
});

it('goes back to Recipes when a share opened the app straight to New recipe', function (): void {
    Native::visit('/recipes/create')
        ->pressBack()
        ->assertReplacedStackWith('/recipes');
});

it('keeps the share for after they sign in', function (): void {
    DB::table('sunny_sync_states')->delete();
    receiveShare('1765630000000-00000001', [['kind' => 'url', 'url' => SHARED_COOKIES_URL]]);

    Native::visit('/recipes/create')->assertReplacedStackWith('/');

    Saloon::assertNothingSent();
    expect(ShareReceiver::pending())->toHaveCount(1);
});

it('sends what they type while they are still in the field, so a share can’t replace it', function (): void {
    $fields = collect();
    $collect = function (array $node) use (&$collect, $fields): void {
        if (isset($node['props']['sync_mode'])) {
            $fields->push($node['props']['sync_mode']);
        }
        array_map($collect, $node['children'] ?? []);
    };
    $collect(Native::visit('/recipes/create')->tree());

    expect($fields)->toHaveCount(11)
        ->and($fields->unique()->values()->all())->toBe(['debounce']);
});

it('still follows links to other screens from New recipe', function (): void {
    Native::visit('/recipes/create')
        ->emitNative('__deeplink', ['uri' => '/recipes'])
        ->assertNavigatedTo('/recipes');
});

it('opens an empty form when nothing was shared', function (): void {
    $async = AsyncTask::fake();

    Native::visit('/recipes/create')
        ->assertSet('source', '')
        ->assertSee('Create recipe');

    $async->assertNotDispatched();
});

it('sends the recipe Safari read from the page along with the link', function (): void {
    $recipe = ['@context' => 'https://schema.org', '@type' => 'Recipe', 'name' => 'Chocolate Chip Cookies', 'image' => ['https://www.seriouseats.com/cookies.jpg']];
    receiveShare('1765630000000-00000001', [[
        'kind' => 'url',
        'url' => SHARED_COOKIES_URL,
        'structuredData' => [
            json_encode(['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'Serious Eats']),
            'not json',
            json_encode(['@context' => 'https://schema.org', '@graph' => [$recipe]]),
        ],
    ]]);

    Native::visit('/recipes/create')->assertSet('name', 'Chocolate Chip Cookies');

    Saloon::assertSent(function (PreviewRecipeImportRequest $request) use ($recipe): bool {
        $body = $request->body()->all();

        return $body['url'] === SHARED_COOKIES_URL
            && json_decode($body['page_data'], true) === [['@context' => 'https://schema.org', '@graph' => [$recipe]]];
    });
});

it('sends the link alone when the shared page had no recipe data', function (?array $structuredData): void {
    receiveShare('1765630000000-00000001', [array_filter(['kind' => 'url', 'url' => SHARED_COOKIES_URL, 'structuredData' => $structuredData])]);

    Native::visit('/recipes/create')->assertSet('name', 'Chocolate Chip Cookies');

    Saloon::assertSent(fn (PreviewRecipeImportRequest $request): bool => $request->body()->all() === ['url' => SHARED_COOKIES_URL]);
})->with([
    'a browser that shares only the link' => [null],
    'no recipe on the page' => [[json_encode(['@type' => 'WebSite', 'name' => 'Serious Eats'])]],
    'too much data' => [[json_encode(['@type' => 'Recipe', 'name' => 'Cookies', 'description' => str_repeat('a', RecipePageData::MAX_LENGTH)])]],
]);

it('sends the page data again when an interrupted import starts over', function (): void {
    receiveShare('1765630000000-00000001', [['kind' => 'url', 'url' => SHARED_COOKIES_URL, 'structuredData' => [json_encode(['@type' => 'Recipe', 'name' => 'Chocolate Chip Cookies'])]]]);

    Native::visit('/recipes/create')
        ->assertSet('name', 'Chocolate Chip Cookies')
        ->set('importing', true)
        ->call('onResume')
        ->assertSet('importing', false);

    Saloon::assertSentCount(2);
    Saloon::assertNotSent(fn (PreviewRecipeImportRequest $request): bool => ! isset($request->body()->all()['page_data']));
});

it('drops the page data once they change the link', function (): void {
    Saloon::fake([PreviewRecipeImportRequest::class => MockResponse::make(['errors' => ['url' => ['No recipe']]], 422)]);
    receiveShare('1765630000000-00000001', [['kind' => 'url', 'url' => SHARED_COOKIES_URL, 'structuredData' => [json_encode(['@type' => 'Recipe', 'name' => 'Chocolate Chip Cookies'])]]]);

    Native::visit('/recipes/create')
        ->input('recipe-source', 'https://example.com/another-recipe')
        ->tap('recipe-import');

    Saloon::assertSent(fn (PreviewRecipeImportRequest $request): bool => $request->body()->all() === ['url' => 'https://example.com/another-recipe']);
});
