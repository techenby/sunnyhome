<?php

use App\Http\Controllers\AppLinkAssociationController;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterSignupController;
use App\Http\Controllers\WebsitePageController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('privacy', WebsitePageController::class)->name('privacy');
Route::get('terms', WebsitePageController::class)->name('terms');
Route::get('delete-account', WebsitePageController::class)->name('delete-account');
Route::get('costs', WebsitePageController::class)->name('costs');
Route::get('alternatives/{alternative}', WebsitePageController::class)->name('alternatives.show');
Route::post('newsletter', NewsletterSignupController::class)
    ->withoutMiddleware(PreventRequestForgery::class)
    ->middleware('throttle:newsletter')
    ->name('newsletter.store');

Route::post('feedback', FeedbackController::class)
    ->withoutMiddleware(PreventRequestForgery::class)
    ->middleware('throttle:feedback')
    ->name('feedback.store');
Route::get('docs/{path?}', DocsController::class)->where('path', '(?!api(\.json)?$).*')->name('docs');

Route::get('.well-known/apple-app-site-association', [AppLinkAssociationController::class, 'apple'])->name('app-links.apple');
Route::get('.well-known/assetlinks.json', [AppLinkAssociationController::class, 'android'])->name('app-links.android');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::livewire('dashboard', 'pages::dashboard')->name('dashboard')->withHead(title: 'Dashboard');
        Route::livewire('welcome', 'pages::onboarding')->name('onboarding')->withHead(title: 'Set up your home');
    });

require __DIR__ . '/inventory.php';
require __DIR__ . '/kiosk.php';
require __DIR__ . '/lists.php';
require __DIR__ . '/recipes.php';
require __DIR__ . '/routines.php';
require __DIR__ . '/settings.php';
