<?php

use App\Http\Integrations\Sunny\Requests\PreviewRecipeImportRequest;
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
