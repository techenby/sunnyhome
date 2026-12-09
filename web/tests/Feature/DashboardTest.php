<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $this->get('/any-team/dashboard')
        ->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $this->actingAs($user = User::factory()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('<title>Dashboard - ' . config('app.name') . '</title>', false);
});

test('the sidebar sends suggestions to the roadmap form', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('href="https://sunnyhome.app/roadmap#feedback"', false)
        ->assertDontSee('suggest.gg');
});
