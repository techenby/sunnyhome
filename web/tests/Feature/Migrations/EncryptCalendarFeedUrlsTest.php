<?php

use App\Models\CalendarFeed;
use Illuminate\Support\Facades\DB;

test('plain feed urls are encrypted and encrypted ones are left alone', function () {
    $plain = CalendarFeed::factory()->create();
    DB::table('calendar_feeds')->where('id', $plain->id)->update(['url' => 'https://example.com/plain.ics']);
    $encrypted = CalendarFeed::factory()->create(['url' => 'https://example.com/encrypted.ics']);
    $before = DB::table('calendar_feeds')->where('id', $encrypted->id)->value('url');

    (require database_path('migrations/2026_12_07_120000_encrypt_calendar_feed_urls.php'))->up();

    expect(DB::table('calendar_feeds')->where('id', $plain->id)->value('url'))->not->toContain('plain.ics')
        ->and($plain->fresh()->url)->toBe('https://example.com/plain.ics')
        ->and(DB::table('calendar_feeds')->where('id', $encrypted->id)->value('url'))->toBe($before)
        ->and($encrypted->fresh()->url)->toBe('https://example.com/encrypted.ics');
});

test('rolling back stores the feed urls in plain text again', function () {
    $feed = CalendarFeed::factory()->create(['url' => 'https://example.com/family.ics']);

    (require database_path('migrations/2026_12_07_120000_encrypt_calendar_feed_urls.php'))->down();

    expect(DB::table('calendar_feeds')->where('id', $feed->id)->value('url'))->toBe('https://example.com/family.ics');
});
