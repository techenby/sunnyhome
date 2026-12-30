<?php

use App\Actions\Calendars\FetchCalendarEvents;
use App\Enums\CalendarColor;
use App\Enums\TeamRole;
use App\Models\CalendarFeed;
use App\Models\Team;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake();
});

test('it checks attendee response status against team member emails', function () {
    $team = Team::factory()->create();
    $team->members()->attach(
        User::factory()->create(['email' => 'zoro@example.com']),
        ['role' => TeamRole::Member->value],
    );
    $team->members()->attach(
        User::factory()->create(['email' => 'nami@example.com']),
        ['role' => TeamRole::Member->value],
    );

    $feed = CalendarFeed::factory()->for($team)->create([
        'name' => 'Crew Calendar',
        'url' => 'https://example.com/calendar.ics',
    ]);

    $events = resolve(FetchCalendarEvents::class)->parse(
        ics: <<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Calendar Test//EN
BEGIN:VEVENT
UID:crew-meeting@example.com
DTSTAMP:20260501T120000Z
DTSTART:20260505T150000Z
DTEND:20260505T160000Z
SUMMARY:Crew Meeting
ATTENDEE;PARTSTAT=ACCEPTED:mailto:zoro@example.com
ATTENDEE;PARTSTAT=DECLINED:mailto:sanji@example.com
END:VEVENT
END:VCALENDAR
ICS,
        feed: $feed,
        from: CarbonImmutable::parse('2026-05-05', 'America/Chicago'),
        days: 1,
    );

    expect($events)->toHaveCount(1)
        ->and($events->first()['response_status'])->toBe('ACCEPTED');
});

test('it records a failure and returns no events when the feed cannot be fetched', function () {
    Http::fake([
        'https://example.com/broken.ics' => Http::response('<!DOCTYPE html>Unauthorized', 401),
    ]);

    $feed = CalendarFeed::factory()->create(['url' => 'https://example.com/broken.ics']);

    $events = resolve(FetchCalendarEvents::class)->handle($feed);

    $feed->refresh();

    expect($events)->toBeEmpty()
        ->and($feed->isFailing())->toBeTrue()
        ->and($feed->last_error)->toBe('The calendar server responded with HTTP 401.');
});

test('it does not retry a failed download on every render', function () {
    Http::fake([
        'https://example.com/broken.ics' => Http::response('', 401),
    ]);

    $feed = CalendarFeed::factory()->create(['url' => 'https://example.com/broken.ics']);

    resolve(FetchCalendarEvents::class)->handle($feed);
    resolve(FetchCalendarEvents::class)->handle($feed);

    Http::assertSentCount(1);
});

test('it downloads a new feed once and reads the stored copy after that', function () {
    Http::fake([
        'https://example.com/crew.ics' => Http::response(file_get_contents(base_path('tests/Fixtures/ics/events.ics'))),
    ]);

    $feed = CalendarFeed::factory()->create(['url' => 'https://example.com/crew.ics']);
    $from = CarbonImmutable::parse('2026-05-05', 'America/Chicago');

    $first = resolve(FetchCalendarEvents::class)->handle($feed, 2, $from);
    $second = resolve(FetchCalendarEvents::class)->handle($feed->fresh(), 2, $from);

    Http::assertSentCount(1);
    Storage::assertExists($feed->icsPath());

    expect($first->pluck('title')->all())->toBe(['Crew Meeting', 'Shore Leave'])
        ->and($second->pluck('title')->all())->toBe(['Crew Meeting', 'Shore Leave'])
        ->and($feed->fresh()->ics_fetched_at)->not->toBeNull();
});

test('it reads the stored copy without downloading the feed', function () {
    Http::fake();

    $feed = CalendarFeed::factory()
        ->withIcs(file_get_contents(base_path('tests/Fixtures/ics/events.ics')))
        ->create(['url' => 'https://example.com/crew.ics']);

    $events = resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'));

    Http::assertNothingSent();

    expect($events->pluck('title')->all())->toBe(['Crew Meeting', 'Shore Leave']);
});

test('it shows events from the stored copy while the feed is failing', function () {
    Http::fake();

    $feed = CalendarFeed::factory()
        ->failing()
        ->withIcs(file_get_contents(base_path('tests/Fixtures/ics/events.ics')))
        ->create(['url' => 'https://example.com/crew.ics']);

    $events = resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'));

    Http::assertNothingSent();

    expect($events->pluck('title')->all())->toBe(['Crew Meeting', 'Shore Leave'])
        ->and($feed->fresh()->isFailing())->toBeTrue();
});

test('it reuses the parsed events until the feed is downloaded again', function () {
    config(['cache.default' => 'database']);

    $feed = CalendarFeed::factory()
        ->withIcs(file_get_contents(base_path('tests/Fixtures/ics/events.ics')))
        ->create(['url' => 'https://example.com/crew.ics']);
    $from = CarbonImmutable::parse('2026-05-05', 'America/Chicago');

    $parsed = resolve(FetchCalendarEvents::class)->handle($feed, 2, $from);

    Storage::delete($feed->icsPath());

    $cached = resolve(FetchCalendarEvents::class)->handle($feed->fresh(), 2, $from);

    expect($cached->all())->toEqual($parsed->all())
        ->and($cached->first()['starts_at']->getTimezone()->getName())->toBe('America/Chicago');

    $this->travel(1)->minutes();
    $feed->storeIcs(str_replace('Crew Meeting', 'Crew Briefing', file_get_contents(base_path('tests/Fixtures/ics/events.ics'))));

    expect(resolve(FetchCalendarEvents::class)->handle($feed->fresh(), 2, $from)->pluck('title')->all())
        ->toBe(['Crew Briefing', 'Shore Leave']);
});

test('it shows the current feed name and color on cached events', function () {
    config(['cache.default' => 'database']);

    $feed = CalendarFeed::factory()
        ->withIcs(file_get_contents(base_path('tests/Fixtures/ics/events.ics')))
        ->create(['name' => 'Crew', 'color' => CalendarColor::Blue, 'url' => 'https://example.com/crew.ics']);
    $from = CarbonImmutable::parse('2026-05-05', 'America/Chicago');

    resolve(FetchCalendarEvents::class)->handle($feed, 2, $from);

    $feed->update(['name' => 'Straw Hats', 'color' => CalendarColor::Red]);

    expect(resolve(FetchCalendarEvents::class)->handle($feed->fresh(), 2, $from)->first())
        ->feed_name->toBe('Straw Hats')
        ->feed_color->toBe(CalendarColor::Red);
});

test('it parses each date range on its own', function () {
    config(['cache.default' => 'database']);

    $feed = CalendarFeed::factory()
        ->withIcs(file_get_contents(base_path('tests/Fixtures/ics/events.ics')))
        ->create(['url' => 'https://example.com/crew.ics']);

    $twoDays = resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'));
    $later = resolve(FetchCalendarEvents::class)->handle($feed->fresh(), 2, CarbonImmutable::parse('2026-06-05', 'America/Chicago'));

    expect($twoDays->pluck('title')->all())->toBe(['Crew Meeting', 'Shore Leave'])
        ->and($later)->toBeEmpty();
});

test('it keeps only the most recently parsed ranges for a feed', function () {
    config(['cache.default' => 'database']);

    $feed = CalendarFeed::factory()
        ->withIcs(file_get_contents(base_path('tests/Fixtures/ics/events.ics')))
        ->create(['url' => 'https://example.com/crew.ics']);

    foreach (range(0, FetchCalendarEvents::CACHED_RANGES) as $week) {
        resolve(FetchCalendarEvents::class)->handle($feed, 7, CarbonImmutable::parse('2026-05-03', 'America/Chicago')->addWeeks($week));
    }

    $ranges = array_keys(Cache::get(FetchCalendarEvents::cacheKey($feed))['ranges']);

    expect($ranges)->toHaveCount(FetchCalendarEvents::CACHED_RANGES)
        ->and($ranges[0])->toStartWith('2026-05-10')
        ->and(end($ranges))->toStartWith('2026-06-14');
});

test('deleting a feed forgets its cached events', function () {
    config(['cache.default' => 'database']);

    $feed = CalendarFeed::factory()
        ->withIcs(file_get_contents(base_path('tests/Fixtures/ics/events.ics')))
        ->create(['url' => 'https://example.com/crew.ics']);

    resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'));

    expect(Cache::has(FetchCalendarEvents::cacheKey($feed)))->toBeTrue();

    $feed->delete();

    expect(Cache::has(FetchCalendarEvents::cacheKey($feed)))->toBeFalse();
});

test('it reads the notes and link of an event', function () {
    $ics = <<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Calendar Test//EN
BEGIN:VEVENT
UID:dentist@example.com
DTSTAMP:20260501T120000Z
DTSTART:20260505T150000Z
DTEND:20260505T160000Z
SUMMARY:Dentist
DESCRIPTION:<p>Bring the insurance card.<br>Ask about the sealant &amp; floss.</p>
URL:https://example.com/appointments/4821
END:VEVENT
BEGIN:VEVENT
UID:scrub@example.com
DTSTAMP:20260501T120000Z
DTSTART:20260505T170000Z
DTEND:20260505T180000Z
SUMMARY:Scrub the deck
URL:javascript:alert(1)
END:VEVENT
END:VCALENDAR
ICS;

    $feed = CalendarFeed::factory()->withIcs($ics)->create();

    $events = resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'));

    expect($events[0])
        ->description->toBe("Bring the insurance card.\nAsk about the sealant & floss.")
        ->url->toBe('https://example.com/appointments/4821')
        ->and($events[1])
        ->description->toBeNull()
        ->url->toBeNull();
});

test('it reads events cached before notes and links were kept', function () {
    config(['cache.default' => 'database']);

    $feed = CalendarFeed::factory()
        ->withIcs(file_get_contents(base_path('tests/Fixtures/ics/events.ics')))
        ->create();
    $from = CarbonImmutable::parse('2026-05-05', 'America/Chicago');

    Cache::put(FetchCalendarEvents::cacheKey($feed), [
        'ics_fetched_at' => $feed->ics_fetched_at->getTimestamp(),
        'ranges' => [$from->toIso8601String() . '/2' => [[
            'title' => 'Crew Meeting',
            'location' => 'The Galley',
            'starts_at' => '2026-05-05T15:00:00+00:00',
            'ends_at' => '2026-05-05T16:00:00+00:00',
            'all_day' => false,
            'response_status' => null,
        ]]],
    ]);

    expect(resolve(FetchCalendarEvents::class)->handle($feed, 2, $from)->first())
        ->title->toBe('Crew Meeting')
        ->description->toBeNull()
        ->url->toBeNull();
});

test('it keeps angle brackets in plain-text notes', function () {
    $ics = <<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Calendar Test//EN
BEGIN:VEVENT
UID:practice@example.com
DTSTAMP:20260501T120000Z
DTSTART:20260505T150000Z
DTEND:20260505T160000Z
SUMMARY:Practice
DESCRIPTION:Under-12s team <10 players needed. Organizer <bob@example.com> & co.
END:VEVENT
END:VCALENDAR
ICS;

    $feed = CalendarFeed::factory()->withIcs($ics)->create();

    expect(resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'))->first())
        ->description->toBe('Under-12s team <10 players needed. Organizer <bob@example.com> & co.');
});

test('it replaces text that is not valid UTF-8', function () {
    $ics = "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Sunny//Calendar Test//EN\r\nBEGIN:VEVENT\r\nUID:cafe@example.com\r\nDTSTAMP:20260501T120000Z\r\nDTSTART:20260505T150000Z\r\nDTEND:20260505T160000Z\r\nSUMMARY:Caf\xE9 lunch\r\nLOCATION:Caf\xE9 Baratie\r\nDESCRIPTION:Order the cr\xEApes\r\nEND:VEVENT\r\nEND:VCALENDAR\r\n";

    $feed = CalendarFeed::factory()->withIcs($ics)->create();

    $event = resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'))->first();

    expect(mb_check_encoding($event['title'] . $event['location'] . $event['description'], 'UTF-8'))->toBeTrue()
        ->and($event['title'])->toBe('Caf? lunch')
        ->and(json_encode($event, JSON_THROW_ON_ERROR))->toBeString();
});

test('it reads the uid of an event', function () {
    $feed = CalendarFeed::factory()
        ->withIcs(file_get_contents(base_path('tests/Fixtures/ics/events.ics')))
        ->create();

    expect(resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'))->pluck('uid')->all())
        ->toBe(['crew-meeting@example.com', 'shore-leave@example.com']);
});

test('it keeps stray angle brackets in notes that also have HTML', function () {
    $ics = <<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Calendar Test//EN
BEGIN:VEVENT
UID:dinner@example.com
DTSTAMP:20260501T120000Z
DTSTART:20260505T150000Z
DTEND:20260505T160000Z
SUMMARY:Dinner
DESCRIPTION:Kids <10 eat free. Bring <b>snacks</b><br>Ask <bob@example.com>
END:VEVENT
END:VCALENDAR
ICS;

    $feed = CalendarFeed::factory()->withIcs($ics)->create();

    expect(resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'))->first())
        ->description->toBe("Kids <10 eat free. Bring snacks\nAsk <bob@example.com>");
});

test('it takes the link from the notes when the event has none', function (string $description, ?string $url) {
    $ics = <<<ICS
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Calendar Test//EN
BEGIN:VEVENT
UID:call@example.com
DTSTAMP:20260501T120000Z
DTSTART:20260505T150000Z
DTEND:20260505T160000Z
SUMMARY:Call
DESCRIPTION:{$description}
END:VEVENT
END:VCALENDAR
ICS;

    $feed = CalendarFeed::factory()->withIcs($ics)->create();

    expect(resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'))->first())
        ->url->toBe($url);
})->with([
    'an HTML link' => ['<a href="javascript:void(0)">Skip</a> <a href="https://zoom.us/j/123?pwd=a&amp;b=c">Join Zoom Meeting</a>', 'https://zoom.us/j/123?pwd=a&b=c'],
    'a plain address' => ['Join at https://meet.google.com/abc-defg-hij then wait', 'https://meet.google.com/abc-defg-hij'],
    'no link' => ['Bring snacks', null],
]);

test('the event link wins over a link in the notes', function () {
    $ics = <<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Calendar Test//EN
BEGIN:VEVENT
UID:call@example.com
DTSTAMP:20260501T120000Z
DTSTART:20260505T150000Z
DTEND:20260505T160000Z
SUMMARY:Call
DESCRIPTION:<a href="https://zoom.us/j/123">Join</a>
URL:https://example.com/appointments/4821
END:VEVENT
END:VCALENDAR
ICS;

    $feed = CalendarFeed::factory()->withIcs($ics)->create();

    expect(resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'))->first())
        ->url->toBe('https://example.com/appointments/4821');
});

test('it reads rich-text notes with any tag name', function (string $notes, string $description) {
    $ics = "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Sunny//Calendar Test//EN\r\nBEGIN:VEVENT\r\nUID:dinner@example.com\r\nDTSTAMP:20260501T120000Z\r\nDTSTART:20260505T150000Z\r\nDTEND:20260505T160000Z\r\nSUMMARY:Dinner\r\nDESCRIPTION:{$notes}\r\nEND:VEVENT\r\nEND:VCALENDAR\r\n";

    $feed = CalendarFeed::factory()->withIcs($ics)->create();

    expect(resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'))->first())
        ->description->toBe($description);
})->with([
    'Google html-blob' => ['<html-blob>Bring <b>snacks</b></html-blob>', 'Bring snacks'],
    'Outlook o:p' => ['<p>Bring snacks<o:p></o:p></p><p>Wear red</p>', "Bring snacks\nWear red"],
    'a comment' => ['<!-- agenda -->Bring <i>snacks</i>', 'Bring snacks'],
    'a lone bracket' => ['Kids <10 eat free. Bring <b>snacks</b>', 'Kids <10 eat free. Bring snacks'],
    'a bracketed word' => ['Press <Enter> to <b>join</b>', 'Press <Enter> to join'],
    'Outlook document' => ['<!DOCTYPE html><html><body><section>Agenda</section><dl><dt>Room</dt><dd>4</dd></dl></body></html>', "Agenda\nRoom\n4"],
    'Word tags' => ['<w:Sdt><p>Bring <v:shape>snacks</v:shape></p></w:Sdt>', 'Bring snacks'],
    'an XML prolog' => ['<?xml version="1.0"?><p>Bring snacks</p>', 'Bring snacks'],
    'line breaks and a link' => ['Agenda:\\n- intros\\n- budget\\nSee <a href="https://x.test">doc</a>', "Agenda:\n- intros\n- budget\nSee doc"],
]);

test('it leaves trailing punctuation off links in plain notes', function (string $notes, string $url) {
    $ics = "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Sunny//Calendar Test//EN\r\nBEGIN:VEVENT\r\nUID:call@example.com\r\nDTSTAMP:20260501T120000Z\r\nDTSTART:20260505T150000Z\r\nDTEND:20260505T160000Z\r\nSUMMARY:Call\r\nDESCRIPTION:{$notes}\r\nEND:VEVENT\r\nEND:VCALENDAR\r\n";

    $feed = CalendarFeed::factory()->withIcs($ics)->create();

    expect(resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'))->first())
        ->url->toBe($url);
})->with([
    'in brackets' => ['Join the call (https://zoom.us/j/123).', 'https://zoom.us/j/123'],
    'end of a sentence' => ['Sign up at https://example.com/signup, then wait!', 'https://example.com/signup'],
    'brackets that belong' => ['See https://en.wikipedia.org/wiki/Foo_(bar).', 'https://en.wikipedia.org/wiki/Foo_(bar)'],
]);

test('it keeps a bracketed link in HTML notes', function () {
    $ics = "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Sunny//Calendar Test//EN\r\nBEGIN:VEVENT\r\nUID:call@example.com\r\nDTSTAMP:20260501T120000Z\r\nDTSTART:20260505T150000Z\r\nDTEND:20260505T160000Z\r\nSUMMARY:Call\r\nDESCRIPTION:Bring <b>snacks</b>. Join <https://zoom.us/j/123> now\r\nEND:VEVENT\r\nEND:VCALENDAR\r\n";

    $feed = CalendarFeed::factory()->withIcs($ics)->create();

    expect(resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'))->first())
        ->description->toBe('Bring snacks. Join <https://zoom.us/j/123> now')
        ->url->toBe('https://zoom.us/j/123');
});

test('it reads notes as Google Calendar sends them', function () {
    $feed = CalendarFeed::factory()->withIcs(file_get_contents(base_path('tests/Fixtures/ics/google-notes.ics')))->create();

    $events = resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'));

    expect($events->map(fn (array $event): array => [$event['description'], $event['url']])->all())->toBe([
        ["Meeting will primarily be in Galley 270.\nZoom information: https://example.zoom.us/j/85012300000\nPassword: SUNNY", 'https://example.zoom.us/j/85012300000'],
        ["Galley 2nd Floor. Food and refreshments provided.\nLimited virtual participation from 4:30-5pm at: https://example.zoom.us/j/83735100000\nCome learn about our projects!\nMap Room Rebuild- Navigation Team\nGalley P&R- Kitchen Crew", 'https://example.zoom.us/j/83735100000'],
        ["Dear crew,\nOn behalf of the Kitchen Committee we invite you to an event on the evening of Tuesday April 17th.\nSummary of event:\nInvitees: everyone on deck\nPurpose: share what is working", 'https://calendar.google.com/event?action=TEMPLATE&tmeid=ABC123&tmsrc=crew%40group.calendar.google.com'],
        ["Details: https://www.example.edu/events/speaker-series\nJoin Zoom Meeting\nexample.zoom.us/j/89046500000 (ID: 89046500000)\nJoin by phone\n(US) +1 555-010-0140\nJoining instructions", 'https://example.zoom.us/j/89046500000'],
        ["Site visit from the board.\nQuestions: nami@example.edu", null],
    ]);
});

test('it reads notes as Outlook sends them', function () {
    $feed = CalendarFeed::factory()->withIcs(file_get_contents(base_path('tests/Fixtures/ics/outlook-notes.ics')))->create();

    $events = resolve(FetchCalendarEvents::class)->handle($feed, 2, CarbonImmutable::parse('2026-05-05', 'America/Chicago'));

    expect($events->map(fn (array $event): array => [$event['description'], $event['url']])->all())->toBe([
        ["Microsoft Teams Need help? (https://aka.ms/JoinTeamsMeeting?omkt=en-US)\nJoin the meeting now (https://teams.microsoft.com/l/meetup-join/19%3ameeting_ABC123%40thread.v2/0?context=%7b%22Tid%22%3a%22abc%22%7d)\nMeeting ID: 262 533 515 116 74\nPasscode: kt62W4yJ\n\nFor organizers: Meeting options (https://teams.microsoft.com/meetingOptions/?organizerId=abc&tenantId=def)", 'https://teams.microsoft.com/l/meetup-join/19%3ameeting_ABC123%40thread.v2/0?context=%7b%22Tid%22%3a%22abc%22%7d'],
        ["Reminder - next week - Monday April 27 @ 12pm ET\n\nPlease join Robin, recruiter at Ohara, to explore careers.\nCheck out Our Vision (https://example.com/vision) and www.example.com/careers (http://www.example.com/careers)\nQuestions: robin@example.edu", 'https://example.com/vision'],
        [null, null],
    ]);
});

test('every block tag also counts as a tag', function () {
    $tags = explode('|', (new ReflectionClassConstant(FetchCalendarEvents::class, 'HTML_TAGS'))->getValue());

    expect(explode('|', (new ReflectionClassConstant(FetchCalendarEvents::class, 'HTML_BLOCKS'))->getValue()))
        ->each(fn ($block) => $block->toBeIn($tags));
});
