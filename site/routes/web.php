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
