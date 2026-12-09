<?php

use App\Http\Controllers\AppRedirectController;
use App\Http\Controllers\OldDocsRedirectController;
use App\Http\Controllers\SitemapController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');
Route::view('roadmap/thanks', 'roadmap.thanks');
Route::view('roadmap/try-again', 'roadmap.try-again');

Route::statamic('newsletter/thanks', 'newsletter', [
    'title' => 'You’re on the list',
    'description' => 'Thanks for signing up for the SunnyHome newsletter.',
    'text' => 'Thanks for signing up. Look out for one short email a month about what’s new in SunnyHome. Every email has a link to unsubscribe.',
    'retry' => false,
]);

Route::statamic('newsletter/try-again', 'newsletter', [
    'title' => 'That didn’t work',
    'description' => 'Signing up for the SunnyHome newsletter didn’t work.',
    'text' => 'We couldn’t sign you up. Check the email address and try again, or wait a few minutes if you’ve tried a few times already.',
    'retry' => true,
]);

Route::get('docs/{section}/{path?}', OldDocsRedirectController::class)
    ->whereIn('section', ['users', 'developers'])
    ->where('path', '.*');

Route::withoutMiddleware(PreventRequestForgery::class)->group(function () {
    Route::any('i/{path}', AppRedirectController::class)->where('path', '.*');
    Route::any('recipes/shared/{path}', AppRedirectController::class)->where('path', '.*');

    Route::any('{prefix}/{path?}', fn (Request $request) => AppRedirectController::to($request))
        ->whereIn('prefix', [
            'api', 'email', 'forgot-password', 'kiosk', 'login', 'logout', 'mcp', 'oauth',
            'passkeys', 'register', 'reset-password', 'sanctum', 'settings', 'storage',
            'two-factor-challenge', 'user',
        ])
        ->where('path', '.*');

    Route::any('.well-known/{path}', fn (Request $request) => AppRedirectController::to($request))
        ->where('path', 'oauth-.*');
});
