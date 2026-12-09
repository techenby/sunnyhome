<?php

use App\Models\User;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;

test('renders successfully', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.meal-planning')
        ->assertOk();
})->group('smoke');

test('leaves meals out of the kiosk sidebar until meal planning ships', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->get(route('kiosk.calendar'))
        ->assertOk()
        ->assertSee(route('kiosk.lists'))
        ->assertDontSee('/kiosk/meal-planning');
});

test('has no kiosk address until meal planning ships', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->get('/' . $user->currentTeam->slug . '/kiosk/meal-planning')
        ->assertNotFound();
});
