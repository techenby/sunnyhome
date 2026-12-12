<?php

use Illuminate\Support\Facades\Blade;

test('shows the lucide icon for an openweather icon code', function (string $code, string $icon) {
    expect(Blade::render('<x-kiosk.weather-icon :code="$code" class="size-7" />', ['code' => $code]))
        ->toContain('size-7"')
        ->toBe(Blade::render('<flux:icon :name="$icon" class="size-7" />', ['icon' => $icon]));
})->with([
    ['01d', 'weather-sun'],
    ['01n', 'weather-moon'],
    ['02d', 'cloud-sun'],
    ['02n', 'cloud-moon'],
    ['03d', 'weather-cloud'],
    ['04n', 'cloudy'],
    ['09d', 'cloud-drizzle'],
    ['10d', 'cloud-sun-rain'],
    ['10n', 'cloud-moon-rain'],
    ['11d', 'cloud-lightning'],
    ['13n', 'cloud-snow'],
    ['50d', 'cloud-fog'],
]);

test('shows nothing for an unknown icon code', function () {
    expect(trim(Blade::render('<x-kiosk.weather-icon code="99d" />')))->toBe('');
});
