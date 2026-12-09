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

test('is hidden from the kiosk until meal planning ships', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->get(route('kiosk.calendar'))
        ->assertOk()
        ->assertSee('Lists')
        ->assertDontSee('Meals');

    actingAs($user)
        ->get('/' . $user->currentTeam->slug . '/kiosk/meal-planning')
        ->assertNotFound();
});
