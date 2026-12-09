<?php

use App\Models\User;
use Bentonow\BentoLaravel\Facades\Bento;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    app()->detectEnvironment(fn (): string => 'production');
    config(['bentonow.secret_key' => 'secret', 'sunny.website_url' => 'https://sunnyhome.app']);
});

test('signing up from the website adds the address to the newsletter and goes back to the thanks page', function () {
    Bento::shouldReceive('addSubscriber')->once()->with('nami@example.com');

    $this->post(route('newsletter.store'), ['email' => 'nami@example.com'])
        ->assertRedirect('https://sunnyhome.app/newsletter/thanks')
        ->assertStatus(303);
});

test('signing up from the website creates no account', function () {
    Bento::shouldReceive('addSubscriber')->once();

    $this->post(route('newsletter.store'), ['email' => 'nami@example.com']);

    expect(User::count())->toBe(0);
});

test('signing up from the website with an account’s email turns the newsletter on for that account', function () {
    $this->freezeSecond();
    $nami = User::factory()->create(['email' => 'nami@example.com', 'newsletter_subscribed_at' => null]);
    Bento::shouldReceive('addSubscriber')->once()->with('Nami@Example.com');

    $this->post(route('newsletter.store'), ['email' => 'Nami@Example.com'])
        ->assertRedirect('https://sunnyhome.app/newsletter/thanks');

    expect($nami->fresh()->newsletter_subscribed_at)->toEqual(now());
});

test('signing up again with an account that already gets the newsletter keeps its date and still tells bento', function () {
    $subscribedAt = now()->subMonth()->startOfSecond();
    $nami = User::factory()->create(['email' => 'nami@example.com', 'newsletter_subscribed_at' => $subscribedAt]);
    Bento::shouldReceive('addSubscriber')->once()->with('nami@example.com');

    $this->post(route('newsletter.store'), ['email' => 'nami@example.com'])
        ->assertRedirect('https://sunnyhome.app/newsletter/thanks');

    expect($nami->fresh()->newsletter_subscribed_at)->toEqual($subscribedAt);
});

test('a bad address goes back to the try again page', function (array $input) {
    Bento::shouldReceive('addSubscriber')->never();

    $this->post(route('newsletter.store'), $input)
        ->assertRedirect('https://sunnyhome.app/newsletter/try-again');
})->with([
    'missing' => [[]],
    'not an email' => [['email' => 'nami']],
    'too long' => [['email' => str_repeat('a', 250) . '@example.com']],
]);

test('a filled honeypot looks like it worked but subscribes nobody', function () {
    Bento::shouldReceive('addSubscriber')->never();

    $this->post(route('newsletter.store'), ['email' => 'bot@example.com', 'website' => 'https://spam.example'])
        ->assertRedirect('https://sunnyhome.app/newsletter/thanks');
});

test('one network can only sign up a few times an hour', function () {
    $this->freezeSecond();
    Bento::shouldReceive('addSubscriber')->times(5);

    foreach (range(1, 5) as $attempt) {
        $this->post(route('newsletter.store'), ['email' => "nami{$attempt}@example.com"])
            ->assertRedirect('https://sunnyhome.app/newsletter/thanks');
    }

    $this->post(route('newsletter.store'), ['email' => 'nami6@example.com'])
        ->assertRedirect('https://sunnyhome.app/newsletter/try-again');
});

test('the website can post to it without a csrf token', function () {
    expect(Route::getRoutes()->getByName('newsletter.store')->excludedMiddleware())
        ->toContain(PreventRequestForgery::class);
});
