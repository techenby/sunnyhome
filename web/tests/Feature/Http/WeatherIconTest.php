<?php

use Illuminate\Support\Facades\Http;

test('serves an openweather icon from the app and caches it', function () {
    Http::fake(['openweathermap.org/img/wn/01d@2x.png' => Http::response('png-bytes')]);

    $this->get('/kiosk/weather-icons/01d.png')
        ->assertOk()
        ->assertHeader('Content-Type', 'image/png')
        ->assertHeader('Cache-Control', 'max-age=2592000, public')
        ->assertContent('png-bytes');

    $this->get('/kiosk/weather-icons/01d.png')->assertContent('png-bytes');

    Http::assertSentCount(1);
});

test('does not serve anything but an icon code', function (string $code) {
    Http::fake();

    $this->get("/kiosk/weather-icons/{$code}.png")->assertNotFound();

    Http::assertNothingSent();
})->with(['../x', '1d', '01x', 'abc']);
