<?php

use App\Support\SunnyApp;

test('displays the landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee(asset('icon.svg'))
        ->assertSee('Log in')
        ->assertSee('Get started')
        ->assertDontSee('Register')
        ->assertSee('Your household, organized')
        ->assertSeeInOrder(['id="features"', 'id="kiosk"', 'id="mobile"', 'id="assistant"', 'id="built-by"'], false)
        ->assertSee('Built by Andy Swick')
        ->assertSee(config('sunny.github_url'))
        ->assertSee(SunnyApp::url('register'))
        ->assertSee(SunnyApp::url('login'))
        ->assertSee('href="/docs"', false)
        ->assertSee('href="/costs"', false)
        ->assertSee('href="/privacy"', false)
        ->assertSee('href="/terms"', false)
        ->assertSee('href="/delete-account"', false);
});

test('promises the app is free and paid for by sponsors', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Free for every household, paid for by sponsors.')
        ->assertSee('Like public radio')
        ->assertSee(config('sunny.sponsor_url'));
});

test('includes a description and preview image for link previews', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<title>' . config('app.name') . '</title>', false)
        ->assertSee('<meta name="description" content="Recipes, lists, routines, calendars, and everything in storage', false)
        ->assertSee('<meta property="og:title" content="' . config('app.name') . '">', false)
        ->assertSee('<meta property="og:image" content="' . asset('images/og-image.png') . '">', false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);

    expect(public_path('images/og-image.png'))->toBeFile();
});

test('describes the app with structured data', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('"@type":"WebSite","name":"SunnyHome"', false)
        ->assertSee('"@type":"WebApplication","name":"SunnyHome"', false)
        ->assertSee('"offers":{"@type":"Offer","price":0,"priceCurrency":"USD"}', false);
});

test('lets visitors switch between kiosk preview tabs', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee("tab = 'calendar'", false)
        ->assertSee("tab = 'routines'", false)
        ->assertSee("tab = 'lists'", false)
        ->assertDontSee("tab = 'meals'", false)
        ->assertSee('Piano lesson')
        ->assertSee('Weekend chores')
        ->assertSee('Birthday wishlist')
        ->assertDontSee('Meal plans and dinner ideas will live here.');
});

test('displays the privacy policy', function () {
    $this->get('/privacy')
        ->assertOk()
        ->assertSee('<title>Privacy Policy - ' . config('app.name') . '</title>', false)
        ->assertSee('<h1', false)
        ->assertSee('Last updated December 8, 2026')
        ->assertSee('Taking your data with you')
        ->assertSee('Crash reports are kept by NativeWatch for up to 90 days.')
        ->assertSee('is not directed to children under 13')
        ->assertSee('Bento</strong> sends our newsletter.', false)
        ->assertSee('<strong>Feedback:</strong>', false)
        ->assertSee('href="/roadmap"', false)
        ->assertDontSee('page views')
        ->assertSee('href="/delete-account"', false)
        ->assertSee('href="/terms"', false);
});

test('explains how to delete an account', function () {
    $this->get('/delete-account')
        ->assertOk()
        ->assertSee('<title>Delete your account - ' . config('app.name') . '</title>', false)
        ->assertSee('Delete your SunnyHome account')
        ->assertSee('Want to keep a copy first?')
        ->assertSee('TechEnby')
        ->assertSeeInOrder(['Settings', 'Delete account', 'Delete my account'])
        ->assertSee('Bento, the service that sends our newsletter')
        ->assertSee('https://my.sunnyhome.app/settings/profile')
        ->assertSee('mailto:andy@sunnyhome.app', false)
        ->assertSee('If you own a team other people use')
        ->assertSee('Make owner')
        ->assertSee('What we delete')
        ->assertSee('What we keep')
        ->assertSee('NativeWatch keeps them for up to 90 days')
        ->assertSee('href="/privacy"', false);
});

test('displays the terms of service', function () {
    $this->get('/terms')
        ->assertOk()
        ->assertSee('Terms of Service')
        ->assertSee('Last updated November 29, 2026')
        ->assertSee('href="/delete-account"', false)
        ->assertSee('href="/privacy"', false);
});

test('loads cloudflare web analytics in production when it is configured', function () {
    app()->detectEnvironment(fn (): string => 'production');
    config(['services.cloudflare.analytics_token' => 'abc123']);

    $this->get('/')
        ->assertOk()
        ->assertSee('<script defer src="https://static.cloudflareinsights.com/beacon.min.js" data-cf-beacon=\'{"token":"abc123"}\'></script>', false);
});

test('loads cloudflare web analytics on the docs', function () {
    app()->detectEnvironment(fn (): string => 'production');
    config(['services.cloudflare.analytics_token' => 'abc123']);

    $this->get('/docs')
        ->assertOk()
        ->assertSee('static.cloudflareinsights.com/beacon.min.js', false);
});

test('leaves analytics out outside production', function () {
    config(['services.cloudflare.analytics_token' => 'abc123']);

    $this->get('/')
        ->assertOk()
        ->assertDontSee('cloudflareinsights.com', false);
});

test('leaves analytics out when cloudflare is not configured', function () {
    app()->detectEnvironment(fn (): string => 'production');
    config(['services.cloudflare.analytics_token' => null]);

    $this->get('/')
        ->assertOk()
        ->assertDontSee('cloudflareinsights.com', false)
        ->assertDontSee('bentonow.com', false);
});

test('serves fonts from the site, not a font service', function () {
    $this->get('/')
        ->assertOk()
        ->assertDontSee('fonts.googleapis.com', false)
        ->assertDontSee('fonts.bunny.net', false);
});
