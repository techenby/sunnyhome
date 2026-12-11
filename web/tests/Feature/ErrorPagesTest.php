<?php

use Illuminate\Support\Facades\Route;

beforeEach(function () {
    config(['app.debug' => false]);

    Route::get('/error-pages-test/broken', fn () => throw new RuntimeException('Boom'));
    Route::get('/error-pages-test/{status}', fn (int $status) => abort($status));
});

test('shows a homey page with a title for each error', function (int $status, string $heading, string $title) {
    $this->get("/error-pages-test/{$status}")
        ->assertStatus($status)
        ->assertSee("<title>{$title} - " . config('app.name') . '</title>', false)
        ->assertSee('Error ' . $status)
        ->assertSee($heading)
        ->assertSee('class="error-house', false)
        ->assertSee('Back to SunnyHome');
})->with([
    [401, 'Nobody\'s home', 'Log in'],
    [403, 'This door is locked', 'No access'],
    [404, 'We couldn\'t find that page', 'Page not found'],
    [419, 'This page went stale', 'Page expired'],
    [429, 'Let\'s take a breather', 'Too many requests'],
    [500, 'Something went wrong on our end', 'Something went wrong'],
    [503, 'We\'re doing some upkeep', 'Down for maintenance'],
]);

test('says a server error was reported and offers to try again', function () {
    $this->get('/error-pages-test/broken')
        ->assertServerError()
        ->assertSee('Something went wrong on our end')
        ->assertSee('We\'ve already been told about it')
        ->assertSee('Try again');
});

test('does not say a missing page was reported', function () {
    $this->get('/this-page-does-not-exist')
        ->assertNotFound()
        ->assertSee('We couldn\'t find that page')
        ->assertDontSee('already been told about it')
        ->assertDontSee('Try again');
});

test('falls back to a general page for other errors', function (int $status, string $heading) {
    $this->get("/error-pages-test/{$status}")
        ->assertStatus($status)
        ->assertSee('Error ' . $status)
        ->assertSee($heading)
        ->assertDontSee('already been told about it');
})->with([
    [405, 'We couldn\'t open that page'],
    [502, 'Something went wrong on our end'],
]);

test('offers ways to reach us when there is a website', function () {
    config([
        'sunny.website_url' => 'https://sunnyhome.app',
        'sunny.feedback_url' => 'https://sunnyhome.app/roadmap#feedback',
        'sunny.feedback_email' => 'help@example.com',
    ]);

    $this->get('/error-pages-test/404')
        ->assertSee('Still stuck?')
        ->assertSee('href="https://sunnyhome.app/roadmap#feedback"', false)
        ->assertSee('href="mailto:help@example.com"', false);
});

test('leaves out ways to reach us without a website', function () {
    config(['sunny.website_url' => '']);

    $this->get('/error-pages-test/404')->assertDontSee('Still stuck?');
});
