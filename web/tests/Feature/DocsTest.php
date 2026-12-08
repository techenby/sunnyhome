<?php

use Laradocs\Icons\IconRegistry;

test('renders the documentation overview with cards, tabs, and branding', function () {
    $this->get('/docs')
        ->assertOk()
        ->assertSee('SunnyHome')
        ->assertSee('Overview')
        ->assertSee('User Guides')
        ->assertSee('Developer Guides')
        ->assertSee('sunny-cards', false)
        ->assertSee('sunny-card', false)
        ->assertSee('laradocs-icon', false);
});

test('renders all user guides including newly added pages', function (string $path, string $heading) {
    $this->get($path)
        ->assertOk()
        ->assertSee($heading);
})->with([
    ['/docs/users', 'Overview'],
    ['/docs/users/getting-started', 'Getting Started'],
    ['/docs/users/routines', 'Routines'],
    ['/docs/users/checklists', 'Lists and Checklists'],
    ['/docs/users/recipes', 'Recipes'],
    ['/docs/users/inventory', 'Inventory'],
    ['/docs/users/teams', 'Teams and Households'],
    ['/docs/users/account-and-security', 'Account and Security'],
    ['/docs/users/mobile-app', 'Mobile App'],
    ['/docs/users/kiosk', 'Kiosk'],
    ['/docs/users/kiosk/getting-started', 'Set Up a Kiosk'],
    ['/docs/users/kiosk/display-settings', 'Display Settings and Features'],
    ['/docs/users/kiosk/calendar-feeds', 'Calendar Feeds'],
    ['/docs/users/ai-assistants', 'Connect an AI Assistant'],
    ['/docs/users/self-hosting', 'Host Your Own SunnyHome'],
]);

test('renders content tabs on multi-platform and provider guides', function () {
    $this->get('/docs/users/routines')
        ->assertOk()
        ->assertSee('laradocs-tab-group', false)
        ->assertSee('Web')
        ->assertSee('Mobile App')
        ->assertSee('Kiosk');

    $this->get('/docs/users/kiosk/calendar-feeds')
        ->assertOk()
        ->assertSee('laradocs-tab-group', false)
        ->assertSee('Proton Calendar')
        ->assertSee('Google Calendar');
});

test('resolves Flux heroicons and rejects invalid icon names', function () {
    $icons = resolve(IconRegistry::class);

    expect($icons->render('sun'))->toContain('<svg')
        ->and($icons->render('sun', 'solid'))->toContain('<svg')
        ->and($icons->render('does-not-exist'))->toBe('')
        ->and($icons->render('../sun'))->toBe('');
});

test('sends the old developer guide addresses to the guides on GitHub', function (string $oldPath, string $guide) {
    $this->get($oldPath)
        ->assertRedirect('https://github.com/techenby/sunnyhome/blob/main/docs/' . $guide);
})->with([
    ['/docs/developers', 'README.md'],
    ['/docs/developers/architecture', 'architecture.md'],
    ['/docs/developers/local-development', 'local-development.md'],
    ['/docs/developers/database', 'database.md'],
    ['/docs/developers/http-api', 'web/http-api.md'],
    ['/docs/developers/mcp/setup', 'web/mcp.md'],
    ['/docs/developers/mobile-ota', 'mobile/ota.md'],
    ['/docs/developers/components/tables', 'web/components/tables.md'],
    ['/docs/developers/components/dashboard', 'web/components/dashboard.md'],
]);
