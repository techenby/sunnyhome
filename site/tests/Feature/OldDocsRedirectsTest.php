<?php

test('sends old user guide links to the new guides for good', function (string $from, string $to) {
    $this->get($from)->assertStatus(301)->assertRedirect($to);
})->with([
    ['/docs/users', '/docs'],
    ['/docs/users/recipes', '/docs/recipes'],
    ['/docs/users/kiosk/getting-started', '/docs/kiosk/set-up'],
    ['/docs/users/kiosk/calendar-feeds', '/docs/kiosk/calendar-feeds'],
]);

test('sends an old user guide that no longer exists to the docs home', function () {
    $this->get('/docs/users/no-such-guide')->assertStatus(301)->assertRedirect('/docs');
});

test('sends old developer guide links to the docs folder on GitHub', function () {
    $this->get('/docs/developers/mcp/setup')
        ->assertStatus(301)
        ->assertRedirect('https://github.com/techenby/sunnyhome/blob/main/docs/web/mcp.md');
});

test('the static page keeps the section, renaming old headings', function () {
    $this->get('/docs/users/routines')
        ->assertSee('<link rel="canonical" href="' . url('docs/routines') . '" />', false)
        ->assertSee('create-a-routine-in-the-main-app\u0022:\u0022create-a-routine-in-the-web-app', false)
        ->assertSee('<meta http-equiv="refresh" content="0;url=/docs/routines" />', false);
});

test('leaves the new guides alone', function () {
    $this->get('/docs/recipes')->assertOk();
});
