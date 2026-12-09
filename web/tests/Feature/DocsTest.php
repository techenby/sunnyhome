<?php

test('sends the docs to the website for good', function (string $from, string $to) {
    $this->get($from)->assertStatus(301)->assertRedirect($to);
})->with([
    ['/docs', 'https://sunnyhome.app/docs'],
    ['/docs/routines', 'https://sunnyhome.app/docs/routines'],
    ['/docs/users/kiosk/getting-started', 'https://sunnyhome.app/docs/users/kiosk/getting-started'],
    ['/docs/developers/mcp/setup?ref=app', 'https://sunnyhome.app/docs/developers/mcp/setup?ref=app'],
]);

test('sends the docs to the website on a self-hosted copy too', function () {
    config(['sunny.website_url' => '']);

    $this->get('/docs/teams')->assertRedirect('https://sunnyhome.app/docs/teams');
});

test('leaves the API reference alone', function () {
    $this->get('/docs/api')->assertHeaderMissing('Location');
    $this->get('/docs/api.json')->assertHeaderMissing('Location');
});
