<?php

use App\Support\SunnyApp;

test('every page footer offers the newsletter', function (string $url) {
    $this->get($url)
        ->assertOk()
        ->assertSee('Stay in the loop')
        ->assertSee('One short email a month about what’s new. Unsubscribe any time.')
        ->assertSee('action="' . SunnyApp::url('newsletter') . '"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="website"', false);
})->with(['/', '/privacy', '/costs']);

test('thanks people for signing up', function () {
    $this->get('/newsletter/thanks')
        ->assertOk()
        ->assertSee('You’re on the list')
        ->assertSee('one short email a month')
        ->assertDontSee('Stay in the loop')
        ->assertDontSee('action="' . SunnyApp::url('newsletter') . '"', false);
});

test('asks people to try again when signing up fails', function () {
    $html = $this->get('/newsletter/try-again')
        ->assertOk()
        ->assertSee('That didn’t work')
        ->assertDontSee('Stay in the loop')
        ->getContent();

    expect(substr_count($html, 'action="' . SunnyApp::url('newsletter') . '"'))->toBe(1);
});

test('the privacy policy covers signing up from the website', function () {
    $this->get('/privacy')
        ->assertOk()
        ->assertSee('the form at the bottom of sunnyhome.app');
});
