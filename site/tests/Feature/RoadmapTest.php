<?php

use App\Support\SunnyApp;

test('shows the roadmap in now, next and later columns', function () {
    $this->get('/roadmap')
        ->assertOk()
        ->assertSee('<title>Roadmap - ' . config('app.name') . '</title>', false)
        ->assertSee('What I&#039;m building, and what&#039;s next', false)
        ->assertSee('No dates, on purpose')
        ->assertSeeInOrder([
            'id="now"', 'The iPhone app in the App Store', 'Kiosk calendar fixes',
            'id="next"', 'Android app', 'Meal planning', 'Kids&#039;',
            'id="later"', 'Wish lists with secret claims', 'Use your own server on mobile',
        ], false)
        ->assertDontSee('Download all your data');
});

test('the feedback form posts to the app with no account', function () {
    $this->get('/roadmap')
        ->assertOk()
        ->assertSee('id="feedback"', false)
        ->assertSee('action="' . SunnyApp::url('feedback') . '"', false)
        ->assertSee('method="POST"', false)
        ->assertSee('name="message"', false)
        ->assertSee('name="about"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="website"', false)
        ->assertSee('<option>Meal planning</option>', false)
        ->assertSee('No account needed.')
        ->assertSee('Your message comes to me by email.')
        ->assertDontSee('name="_token"', false);
});

test('the app sends people back to a thanks page or a try again page', function () {
    $this->get('/roadmap/thanks')
        ->assertOk()
        ->assertSee('Thanks for telling me')
        ->assertSee('href="/roadmap"', false);

    $this->get('/roadmap/try-again')
        ->assertOk()
        ->assertSee('Your message wasn&#039;t sent', false)
        ->assertSee('href="/roadmap#feedback"', false)
        ->assertSee('mailto:andy@sunnyhome.app', false);
});

test('the static build includes the thanks and try again pages', function () {
    expect(config('statamic.ssg.urls'))->toContain('/roadmap/thanks', '/roadmap/try-again');
});

test('the roadmap is linked from the footer, the docs and the maple page', function (string $page) {
    $this->get($page)->assertOk()->assertSee('href="/roadmap', false);
})->with(['/', '/docs', '/alternatives/maple']);

test('the maple page links what is planned to the roadmap', function () {
    $this->get('/alternatives/maple')
        ->assertOk()
        ->assertSee('<a href="/roadmap#next"', false);
});
