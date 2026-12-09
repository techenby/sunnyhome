<?php

use App\Actions\Teams\BuildTeamExport;
use App\Actions\Teams\LeaveTeam;
use App\Actions\Teams\RequestTeamExport;
use App\Enums\ItemType;
use App\Enums\TeamRole;
use App\Jobs\PrepareTeamExport;
use App\Models\CalendarFeed;
use App\Models\Checklist;
use App\Models\ChecklistItem;
use App\Models\Item;
use App\Models\Recipe;
use App\Models\Routine;
use App\Models\RoutineOccurrence;
use App\Models\RoutineOccurrenceStep;
use App\Models\RoutineStep;
use App\Models\TeamExport;
use App\Models\User;
use App\Notifications\Teams\TeamExportFailed;
use App\Notifications\Teams\TeamExportReady;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake();
});

/** @return array<string, string> */
function readExport(string $path): array
{
    $zip = new ZipArchive;
    $zip->open($path);
    $files = [];

    for ($i = 0; $i < $zip->numFiles; $i++) {
        $name = $zip->getNameIndex($i);
        $files[$name] = $zip->getFromName($name);
    }

    $zip->close();
    File::delete($path);

    return $files;
}

test('any member can ask for a download from team settings', function () {
    Queue::fake();
    $luffy = User::factory()->create();
    $crew = $luffy->currentTeam;
    $zoro = User::factory()->create();
    $crew->memberships()->create(['user_id' => $zoro->id, 'role' => TeamRole::Member]);

    Livewire::actingAs($zoro)
        ->test('pages::teams.edit', ['team' => $crew])
        ->assertSee('Download your household')
        ->call('requestExport')
        ->assertSee('We’re preparing your download');

    $export = TeamExport::sole();
    expect($export->user_id)->toBe($zoro->id)
        ->and($export->team_id)->toBe($crew->id);
    Queue::assertPushed(PrepareTeamExport::class, fn ($job) => $job->export->is($export));
});

test('a second request waits for the first download to finish', function () {
    Queue::fake();
    $nami = User::factory()->create();

    Livewire::actingAs($nami)
        ->test('pages::teams.edit', ['team' => $nami->currentTeam])
        ->call('requestExport')
        ->call('requestExport');

    expect(TeamExport::count())->toBe(1);
    Queue::assertPushed(PrepareTeamExport::class, 1);
});

test('a member can download a household 3 times a day', function () {
    Queue::fake();
    $usopp = User::factory()->create();
    $component = Livewire::actingAs($usopp)->test('pages::teams.edit', ['team' => $usopp->currentTeam]);

    foreach (range(1, 4) as $attempt) {
        $component->call('requestExport');
        TeamExport::query()->update(['completed_at' => now()]);
    }

    expect(TeamExport::count())->toBe(3);
});

test('the download holds the household, its recipes, lists, routines, inventory and photos', function () {
    $luffy = User::factory()->create(['name' => 'Monkey D. Luffy', 'email' => 'luffy@example.com']);
    $crew = $luffy->currentTeam;
    $crew->update(['name' => 'Straw Hats']);
    $sanji = User::factory()->create(['name' => 'Sanji']);
    $crew->memberships()->create(['user_id' => $sanji->id, 'role' => TeamRole::Admin]);

    Storage::put('recipes/meat.jpg', 'meat photo');
    Recipe::factory()->for($crew)->create([
        'name' => 'Sea King Meat',
        'source' => 'Inspired by One Piece, Chapter 1',
        'servings' => '4',
        'prep_time' => '15m',
        'cook_time' => '1h 30m',
        'tags' => ['dinner'],
        'ingredients' => "# Meat\n1 sea king\n2 tbsp salt",
        'instructions' => "# Grill\nLight the fire\nCook it",
        'photo_path' => 'recipes/meat.jpg',
    ]);
    Recipe::factory()->for(User::factory()->create()->currentTeam)->create(['name' => 'Someone else’s soup']);

    $shopping = Checklist::factory()->for($crew)->create(['name' => 'Groceries', 'user_id' => null]);
    ChecklistItem::factory()->for($shopping)->create(['name' => 'Meat', 'completed_at' => now(), 'completed_by' => $sanji->id]);
    Checklist::factory()->for($crew)->create(['name' => 'Luffy’s list', 'user_id' => $luffy->id]);
    Checklist::factory()->for($crew)->create(['name' => 'Sanji’s list', 'user_id' => $sanji->id]);

    $routine = Routine::factory()->for($crew)->create(['name' => 'Morning watch', 'user_id' => null]);
    $mast = RoutineStep::factory()->for($routine)->create(['name' => 'Climb the mast']);
    $yesterday = RoutineOccurrence::factory()->for($routine)->dueOn($crew->today()->subDay())->create();
    RoutineOccurrenceStep::factory()->for($yesterday, 'occurrence')->for($mast, 'step')->completed($sanji)->create();
    RoutineOccurrence::factory()->for($routine)->dueOn($crew->today()->addDay())->create();
    Routine::factory()->for($crew)->create(['name' => 'Sanji’s routine', 'user_id' => $sanji->id]);

    $ship = Item::factory()->for($crew)->create(['name' => 'Thousand Sunny', 'type' => ItemType::Location]);
    $galley = Item::factory()->for($crew)->create(['name' => 'Galley', 'type' => ItemType::Bin, 'parent_id' => $ship->id]);
    Storage::put('items/fridge.jpg', 'fridge photo');
    Item::factory()->for($crew)->withPhoto('items/fridge.jpg')->create(['name' => 'Fridge', 'parent_id' => $galley->id, 'metadata' => ['Lock' => 'Combination']]);

    CalendarFeed::factory()->for($crew)->create(['name' => 'Crew', 'url' => 'https://calendar.example.com/secret.ics']);

    $files = readExport((new BuildTeamExport)->handle($crew, $luffy));
    $household = json_decode($files['household.json'], true);

    expect(array_keys($files))->toContain('README.txt', 'lists.csv', 'inventory.csv', 'recipes/sea-king-meat.json', 'recipes/sea-king-meat-photo.jpg', 'inventory/photos/fridge-' . Item::firstWhere('name', 'Fridge')->id . '-1.jpg')
        ->and($files['recipes/sea-king-meat-photo.jpg'])->toBe('meat photo')
        ->and($household['household']['name'])->toBe('Straw Hats')
        ->and($household['exported_by']['email'])->toBe('luffy@example.com')
        ->and(collect($household['members'])->pluck('role', 'name')->all())->toBe(['Monkey D. Luffy' => 'owner', 'Sanji' => 'admin'])
        ->and(collect($household['recipes'])->pluck('name')->all())->toBe(['Sea King Meat'])
        ->and(collect($household['lists'])->pluck('belongs_to', 'name')->all())->toBe(['Groceries' => null, 'Luffy’s list' => 'Monkey D. Luffy', 'Sanji’s list' => 'Sanji'])
        ->and($household['lists'][0]['items'][0]['completed_by'])->toBe('Sanji')
        ->and(collect($household['routines'])->pluck('belongs_to', 'name')->all())->toBe(['Morning watch' => null, 'Sanji’s routine' => 'Sanji'])
        ->and($household['routines'][0]['steps'])->toBe(['Climb the mast'])
        ->and($household['routines'][0]['history'])->toHaveCount(1)
        ->and($household['routines'][0]['history'][0]['date'])->toBe($crew->today()->subDay()->toDateString())
        ->and($household['routines'][0]['history'][0]['steps'][0]['completed_by'])->toBe('Sanji')
        ->and($files['routine-history.csv'])->toContain('"Morning watch",' . $crew->today()->subDay()->toDateString() . ',"Climb the mast",')
        ->and(collect($household['inventory'])->firstWhere('name', 'Fridge')['inside'])->toBe(['Thousand Sunny', 'Galley'])
        ->and($household['calendars'])->toBe([['name' => 'Crew', 'color' => CalendarFeed::firstWhere('name', 'Crew')->color->value]])
        ->and($files['household.json'])->not->toContain('secret.ics')
        ->and($files['inventory.csv'])->toContain('Fridge,item,"Thousand Sunny > Galley","Lock: Combination",inventory/photos/fridge-')
        ->and($files['lists.csv'])->toContain('Groceries,todo,,Meat,,');

    $recipe = json_decode($files['recipes/sea-king-meat.json'], true);
    expect($recipe)->not->toHaveKey('url')
        ->and($recipe)->toMatchArray([
            '@context' => 'https://schema.org',
            '@type' => 'Recipe',
            'name' => 'Sea King Meat',
            'image' => 'sea-king-meat-photo.jpg',
            'isBasedOn' => 'Inspired by One Piece, Chapter 1',
            'recipeYield' => '4',
            'prepTime' => 'PT15M',
            'cookTime' => 'PT1H30M',
            'keywords' => 'dinner',
            'recipeIngredient' => ['1 sea king', '2 tbsp salt'],
            'recipeInstructions' => [[
                '@type' => 'HowToSection',
                'name' => 'Grill',
                'itemListElement' => [
                    ['@type' => 'HowToStep', 'text' => 'Light the fire'],
                    ['@type' => 'HowToStep', 'text' => 'Cook it'],
                ],
            ]],
        ]);
});

test('spreadsheet cells cannot start a formula', function () {
    $robin = User::factory()->create();
    $list = Checklist::factory()->for($robin->currentTeam)->create(['name' => 'Poneglyphs', 'user_id' => null]);
    ChecklistItem::factory()->for($list)->create(['name' => '=HYPERLINK("https://example.com")']);

    $files = readExport((new BuildTeamExport)->handle($robin->currentTeam, $robin));

    expect($files['lists.csv'])->toContain('"\'=HYPERLINK(""https://example.com"")"');
});

test('the job stores the zip and emails a signed link', function () {
    Notification::fake();
    $franky = User::factory()->create();
    $export = $franky->currentTeam->exports()->create(['user_id' => $franky->id]);

    dispatch_sync(new PrepareTeamExport($export));

    $export->refresh();
    expect($export->completed_at)->not->toBeNull()
        ->and($export->expires_at->isSameDay(now()->addDays(7)))->toBeTrue()
        ->and(Storage::exists($export->path))->toBeTrue()
        ->and($export->path)->toStartWith("exports/{$franky->currentTeam->id}/");
    Notification::assertSentTo($franky, TeamExportReady::class, function (TeamExportReady $notification) use ($franky) {
        $url = $notification->toMail($franky)->actionUrl;

        return str_contains($url, '/settings/exports/') && str_contains($url, 'signature=');
    });
});

test('the person who asked can download it through the signed link', function () {
    $brook = User::factory()->create();
    Storage::put('exports/brook.zip', 'zip');
    $export = TeamExport::factory()->for($brook->currentTeam)->for($brook)->ready('exports/brook.zip')->create();
    $url = URL::temporarySignedRoute('team-exports.download', $export->expires_at, ['export' => $export]);

    $this->actingAs($brook)->get($url)->assertRedirect();
    $this->actingAs($brook)->get(route('team-exports.download', $export))->assertForbidden();
});

test('nobody else can use the link, and it stops working when the member leaves', function () {
    $owner = User::factory()->create();
    $chopper = User::factory()->create();
    $owner->currentTeam->memberships()->create(['user_id' => $chopper->id, 'role' => TeamRole::Member]);
    Storage::put('exports/chopper.zip', 'zip');
    $export = TeamExport::factory()->for($owner->currentTeam)->for($chopper)->ready('exports/chopper.zip')->create();
    $url = URL::temporarySignedRoute('team-exports.download', $export->expires_at, ['export' => $export]);

    $this->get($url)->assertRedirect(route('login'));
    $this->actingAs($owner)->get($url)->assertForbidden();

    (new LeaveTeam)->handle($chopper, $owner->currentTeam);

    expect(TeamExport::count())->toBe(0)
        ->and(Storage::exists('exports/chopper.zip'))->toBeFalse();
});

test('expired downloads are pruned with their files', function () {
    $jinbe = User::factory()->create();
    $team = $jinbe->currentTeam;
    Storage::put('exports/old.zip', 'zip');
    Storage::put('exports/new.zip', 'zip');
    $team->exports()->create(['user_id' => $jinbe->id, 'path' => 'exports/old.zip', 'completed_at' => now()->subDays(8), 'expires_at' => now()->subDay()]);
    $fresh = TeamExport::factory()->for($team)->for($jinbe)->ready('exports/new.zip')->create();
    $stuck = $team->exports()->create(['user_id' => $jinbe->id]);
    $stuck->forceFill(['created_at' => now()->subDays(2)])->save();

    $this->artisan('model:prune', ['--model' => [TeamExport::class]]);

    expect(TeamExport::pluck('id')->all())->toBe([$fresh->id])
        ->and(Storage::exists('exports/old.zip'))->toBeFalse()
        ->and(Storage::exists('exports/new.zip'))->toBeTrue();
});

test('deleting an account deletes its downloads', function () {
    $vivi = User::factory()->create();
    Storage::put('exports/vivi.zip', 'zip');
    TeamExport::factory()->for($vivi->currentTeam)->for($vivi)->ready('exports/vivi.zip')->create();

    $vivi->purge();

    expect(Storage::exists('exports/vivi.zip'))->toBeFalse();
});

test('a failed download emails the member and does not count toward the limit', function () {
    Queue::fake();
    Notification::fake();
    $zoro = User::factory()->create();
    $team = $zoro->currentTeam;
    $request = new RequestTeamExport;

    foreach (range(1, 2) as $attempt) {
        $request->handle($team, $zoro);
        TeamExport::query()->update(['completed_at' => now()]);
    }

    $failed = $request->handle($team, $zoro);
    (new PrepareTeamExport($failed))->failed(new RuntimeException('Out of disk'));

    Notification::assertSentTo($zoro, TeamExportFailed::class);
    expect(TeamExport::find($failed->id))->toBeNull()
        ->and($request->handle($team, $zoro)->exists)->toBeTrue();
});

test('one builder can make two downloads without mixing them', function () {
    $build = new BuildTeamExport;
    $robin = User::factory()->create();
    $list = Checklist::factory()->for($robin->currentTeam)->create(['name' => 'Poneglyphs']);
    ChecklistItem::factory()->for($list)->create(['name' => 'Alabasta']);
    $franky = User::factory()->create();

    readExport($build->handle($robin->currentTeam, $robin));
    $files = readExport($build->handle($franky->currentTeam, $franky));

    expect($files['lists.csv'])->not->toContain('Alabasta')
        ->and(array_keys($files))->toContain('household.json');
});

test('a download that was cancelled while it was being made leaves nothing behind', function () {
    Notification::fake();
    $chopper = User::factory()->create();
    $export = TeamExport::factory()->for($chopper->currentTeam)->for($chopper)->create();
    $job = new PrepareTeamExport($export);
    $export->delete();

    $job->handle(new BuildTeamExport);

    expect(Storage::allFiles())->toBe([]);
    Notification::assertNothingSent();
});

test('a team name with no letters still gives the download a name', function () {
    $brook = User::factory()->create();
    $brook->currentTeam->update(['name' => '🎻💀']);
    $export = TeamExport::factory()->for($brook->currentTeam)->for($brook)->create(['created_at' => '2026-12-08 12:00:00']);

    expect($export->fileName())->toBe('household-2026-12-08.zip');
});
