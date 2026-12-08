<?php

use App\Jobs\PrepareTeamExport;
use App\Mcp\Tools\Teams\ExportTeam;
use App\Models\TeamExport;
use App\Models\User;
use Illuminate\Support\Facades\Queue;
use Tests\Feature\Mcp\SunnyTestServer;

test('it emails the user a download of the current team', function () {
    Queue::fake();
    $user = User::factory()->create(['email' => 'nami@example.com']);
    $user->currentTeam->update(['name' => 'Straw Hats']);

    SunnyTestServer::actingAs($user)
        ->tool(ExportTeam::class)
        ->assertOk()
        ->assertSee('A copy of "Straw Hats" is being prepared. A download link will be emailed to nami@example.com');

    expect(TeamExport::sole()->user_id)->toBe($user->id);
    Queue::assertPushed(PrepareTeamExport::class, 1);
});

test('it stops after 3 downloads a day', function () {
    Queue::fake();
    $user = User::factory()->create();

    foreach (range(1, 3) as $attempt) {
        SunnyTestServer::actingAs($user)->tool(ExportTeam::class)->assertOk();
        TeamExport::query()->update(['completed_at' => now()]);
    }

    SunnyTestServer::actingAs($user)
        ->tool(ExportTeam::class)
        ->assertHasErrors(['You can download this household 3 times a day. Try again tomorrow.']);
});
