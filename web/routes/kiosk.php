<?php

use App\Http\Controllers\WeatherIconController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;

Route::livewire('kiosk', 'pages::kiosk.index')->middleware('throttle:kiosk-pairing')->name('kiosk.index')->withHead(title: 'Kiosk');

Route::get('kiosk/weather-icons/{code}.png', WeatherIconController::class)
    ->where('code', '[0-9]{2}[dn]')
    ->middleware('cache.headers:public;max_age=2592000;etag')
    ->name('kiosk.weather-icon');

Route::livewire('kiosk/pair/{code}', 'pages::kiosk.pair')
    ->middleware(['auth', 'verified'])
    ->name('kiosk.pair')
    ->withHead(title: 'Pair kiosk');

Route::prefix('{current_team}/kiosk')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->name('kiosk')
    ->group(function (): void {
        Route::livewire('configure/preview', 'pages::kiosk.configure.preview')->name('.configure.preview')->withHead(title: 'Kiosk preview');
        Route::livewire('configure/calendar', 'pages::kiosk.configure.calendar')->name('.configure.calendar')->withHead(title: 'Kiosk calendars');
        Route::livewire('configure/settings', 'pages::kiosk.configure.settings')->name('.configure.settings')->withHead(title: 'Kiosk settings');

        Route::livewire('calendar', 'pages::kiosk.calendar')->name('.calendar')->withHead(title: 'Calendar');
        Route::livewire('routines', 'pages::kiosk.routines')->name('.routines')->withHead(title: 'Routines');
        Route::livewire('lists', 'pages::kiosk.lists')->name('.lists')->withHead(title: 'Lists');
    });
