<?php

test('shows the docs home with cards for the guides', function () {
    $this->get('/docs')
        ->assertOk()
        ->assertSee('<title>Docs - ' . config('app.name') . '</title>', false)
        ->assertSee('SunnyHome docs')
        ->assertSee('Around the house')
        ->assertSee('href="/docs/getting-started"', false)
        ->assertSee('Create your account, set up your home, and find your way around.')
        ->assertDontSee('Up next');
});

test('shows a guide with its header, steps and contents', function () {
    $this->get('/docs/routines')
        ->assertOk()
        ->assertSee('<title>Routines - ' . config('app.name') . '</title>', false)
        ->assertSee('<meta name="description" content="Checklists that repeat on a schedule', false)
        ->assertSeeInOrder(['Docs', 'Around the house', 'Routines'])
        ->assertSeeInOrder(['Web', 'Mobile', 'Kiosk'])
        ->assertSee('<h2 id="create-a-routine-in-the-web-app">', false)
        ->assertSee('href="#create-a-routine-in-the-web-app"', false)
        ->assertSee('<ol>', false)
        ->assertSee('data-pagefind-body', false);
});

test('marks the current guide in the sidebar', function () {
    $this->get('/docs/recipes')
        ->assertOk()
        ->assertSeeInOrder(['Start here', 'Around the house', 'On the wall', 'Your people', 'More ways in'])
        ->assertSeeInOrder(['href="/docs/recipes"', 'aria-current="page"'], false);
});

test('nests the kiosk guides under kiosk', function () {
    $this->get('/docs/kiosk/calendar-feeds')
        ->assertOk()
        ->assertSeeInOrder(['Docs', 'On the wall', 'Kiosk', 'Calendar feeds'])
        ->assertSee('alt="The kiosk Calendar feeds page with the Add feed button."', false)
        ->assertSee('src="/assets/docs/kiosk/calendar-feeds/kiosk-calendar-feeds.png"', false);
});

test('shows callouts', function () {
    $this->get('/docs/account-and-security')
        ->assertOk()
        ->assertSee('Important')
        ->assertSee('Changing your password signs you out everywhere else')
        ->assertSee('Careful')
        ->assertSee('Deleting your account is permanent and can&#039;t be undone.', false);
});

test('links to the next and previous guide', function () {
    $this->get('/docs/routines')
        ->assertOk()
        ->assertSeeInOrder(['Up next', 'Lists and checklists'])
        ->assertSee('Back to Getting started')
        ->assertSee('2 of 14 in the guide');
});

test('every guide loads', function (string $path) {
    $this->get($path)->assertOk();
})->with([
    '/docs/getting-started',
    '/docs/checklists',
    '/docs/inventory',
    '/docs/kiosk',
    '/docs/kiosk/set-up',
    '/docs/kiosk/display-settings',
    '/docs/teams',
    '/docs/mobile-app',
    '/docs/ai-assistants',
    '/docs/self-hosting',
]);
