<?php

use App\Models\KioskDevice;
use App\Models\Recipe;
use App\Models\User;

test('sends guests to the login page', function () {
    $this->get('/')->assertRedirect(route('login'));
});

test('sends signed-in people to their dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/')
        ->assertRedirect(route('dashboard', ['current_team' => $user->currentTeam->slug]));
});

test('has no sitemap', function () {
    $this->get('/sitemap.xml')->assertNotFound();
});

test('sends the old website pages to the website when it is set', function (string $path) {
    config(['sunny.website_url' => 'https://sunnyhome.app']);

    $this->get($path)->assertStatus(301)->assertRedirect('https://sunnyhome.app' . $path);
})->with(['/privacy', '/terms', '/delete-account', '/costs', '/alternatives/maple']);

test('has no website pages without a website', function (string $path) {
    config(['sunny.website_url' => '']);

    $this->get($path)->assertNotFound();
})->with(['/privacy', '/terms', '/delete-account', '/costs', '/alternatives/maple']);

test('links the logo to the website when it is set', function () {
    config(['sunny.website_url' => 'https://sunnyhome.app']);

    $this->get(route('login'))->assertOk()->assertSee('href="https://sunnyhome.app"', false);
    $this->get(route('recipes.shared', Recipe::factory()->shared()->create()->share_token))
        ->assertOk()
        ->assertSee('href="https://sunnyhome.app"', false);
});

test('links the logo to the app without a website', function () {
    config(['sunny.website_url' => '']);

    $this->get(route('login'))->assertOk()->assertSee('href="' . route('home') . '"', false);
    $this->get(route('recipes.shared', Recipe::factory()->shared()->create()->share_token))
        ->assertOk()
        ->assertSee('href="' . route('home') . '"', false);
});

test('links the footer to the website when it is set', function () {
    config(['sunny.website_url' => 'https://sunnyhome.app']);

    $recipe = Recipe::factory()->shared()->create();

    $this->get(route('recipes.shared', $recipe->share_token))
        ->assertOk()
        ->assertSee('https://sunnyhome.app/privacy', false)
        ->assertSee('https://sunnyhome.app/terms', false)
        ->assertSee('https://sunnyhome.app/delete-account', false)
        ->assertSee('https://sunnyhome.app/costs', false)
        ->assertSee(config('costs.sponsor_url'), false);
});

test('leaves website links out of the footer without a website', function () {
    config(['sunny.website_url' => '']);

    $recipe = Recipe::factory()->shared()->create();

    $this->get(route('recipes.shared', $recipe->share_token))
        ->assertOk()
        ->assertSee('https://github.com/techenby/sunnyhome', false)
        ->assertDontSee('/privacy', false)
        ->assertDontSee('/costs', false)
        ->assertDontSee(config('costs.sponsor_url'), false);
});

test('robots.txt keeps a self-hosted copy out of search', function () {
    config(['sunny.website_url' => '']);

    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertContent("User-agent: *\nDisallow: /\n");
});

test('robots.txt lets search engines read only the docs when the website is set', function () {
    config(['sunny.website_url' => 'https://sunnyhome.app']);

    $this->get('/robots.txt')
        ->assertOk()
        ->assertContent("User-agent: *\nDisallow: /\nAllow: /docs\n\nSitemap: " . route('laradocs.sitemap') . "\n");
});

test('guest pages do not load bento', function () {
    app()->detectEnvironment(fn (): string => 'production');
    config(['bentonow.site_uuid' => 'site-uuid']);

    $this->get(route('login'))->assertOk()->assertDontSee('bentonow.com', false);
});

test('onboarding does not load bento', function () {
    app()->detectEnvironment(fn (): string => 'production');
    config(['bentonow.site_uuid' => 'site-uuid']);

    $this->actingAs(User::factory()->needsOnboarding()->create())
        ->get(route('onboarding'))
        ->assertOk()
        ->assertDontSee('bentonow.com', false);
});

test('the app does not load bento or identify the user to it', function () {
    app()->detectEnvironment(fn (): string => 'production');
    config(['bentonow.site_uuid' => 'site-uuid']);

    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('bentonow.com', false)
        ->assertDontSee('bento.identify', false);
});

test('the kiosk does not load bento', function () {
    app()->detectEnvironment(fn (): string => 'production');
    config(['bentonow.site_uuid' => 'site-uuid']);
    $user = User::factory()->create();
    $device = KioskDevice::factory()->paired($user, $user->currentTeam)->create();

    $this->actingAs($user)
        ->withSession(['kiosk_device_id' => $device->id])
        ->get(route('kiosk.calendar', ['current_team' => $user->currentTeam->slug]))
        ->assertOk()
        ->assertDontSee('bentonow.com', false);
});
