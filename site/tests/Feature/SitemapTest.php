<?php

test('lists the public pages in the sitemap', function () {
    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml')
        ->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false)
        ->assertSee('<loc>' . url('/') . '</loc>', false)
        ->assertSee('<loc>' . url('costs') . '</loc>', false)
        ->assertSee('<loc>' . url('privacy') . '</loc>', false)
        ->assertSee('<loc>' . url('terms') . '</loc>', false)
        ->assertSee('<loc>' . url('delete-account') . '</loc>', false)
        ->assertSee('<loc>' . url('alternatives/maple') . '</loc>', false)
        ->assertSee('<loc>' . url('roadmap') . '</loc>', false)
        ->assertSee('<loc>' . url('docs') . '</loc>', false)
        ->assertSee('<loc>' . url('docs/kiosk/calendar-feeds') . '</loc>', false)
        ->assertDontSee('roadmap/thanks', false)
        ->assertDontSee('meal-planning', false);
});

test('robots.txt points crawlers at the sitemap', function () {
    expect(file_get_contents(public_path('robots.txt')))
        ->toContain('Sitemap: https://sunnyhome.app/sitemap.xml')
        ->not->toContain('docs/sitemap.xml');
});
