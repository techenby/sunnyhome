<?php

use App\Models\CalendarFeed;
use App\Models\Team;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    Storage::fake();

    $team = Team::factory()->create(['timezone' => 'America/Chicago', 'screensaver_after' => 0, 'return_home_after' => 0]);
    $user = User::factory()->memberOf($team)->create();
    CalendarFeed::factory()->for($team)->create(['url' => 'https://example.com/family.ics', 'name' => 'Family']);

    $today = CarbonImmutable::now('America/Chicago')->format('Ymd');

    Http::fake([
        'https://example.com/family.ics' => Http::response(<<<ICS
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:drop-off
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:{$today}T073000
DTEND;TZID=America/Chicago:{$today}T080000
SUMMARY:School drop-off
END:VEVENT
BEGIN:VEVENT
UID:dentist
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:{$today}T100000
DTEND;TZID=America/Chicago:{$today}T110000
SUMMARY:Chopper dentist
LOCATION:Drum Kingdom Dental
DESCRIPTION:Bring the insurance card.
URL:https://example.com/appointments/4821
END:VEVENT
BEGIN:VEVENT
UID:movie
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:{$today}T190000
DTEND;TZID=America/Chicago:{$today}T203000
SUMMARY:Family movie night
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    actingAs($user);
});

test('tapping an event shows its details with a QR code for its link', function () {
    visit(route('kiosk.calendar', ['format' => 'day'], absolute: false))
        ->resize(1280, 800)
        ->assertNoJavaScriptErrors()
        ->waitForText('Chopper dentist')
        ->click('Chopper dentist')
        ->waitForText('Bring the insurance card.')
        ->assertSeeIn('[data-event-details]', 'Family')
        ->assertSeeIn('[data-event-details]', '10:00 - 11:00 AM')
        ->assertSeeIn('[data-event-details]', 'Drum Kingdom Dental')
        ->assertSeeIn('[data-event-details]', 'example.com/appointments/4821')
        ->waitForEvent('networkidle')
        ->assertScript("document.querySelector('[data-event-details] svg path, [data-event-details] svg rect') !== null")
        ->click('[data-event-details] [aria-label="Close"]')
        ->assertDontSee('Bring the insurance card.')
        ->assertNoJavaScriptErrors();
});

test('tapping more in month view shows the whole day', function () {
    visit(route('kiosk.calendar', ['format' => 'month'], absolute: false))
        ->resize(1920, 1080)
        ->assertNoJavaScriptErrors()
        ->waitForText('School drop-off')
        ->assertSee('+1 more')
        ->click('[data-day]')
        ->waitForText('Open in Day view')
        ->assertSee('3 events')
        ->assertSee('Family movie night')
        ->click('Family movie night')
        ->waitForText('7:00 - 8:30 PM')
        ->click('[data-event-details] [aria-label="Close"]')
        ->click('Open in Day view')
        ->waitForText('12 AM')
        ->assertScript("new URLSearchParams(location.search).get('format')", 'day')
        ->assertNoJavaScriptErrors();
});

test('day view marks the current time and opens near it', function () {
    $this->travelTo(CarbonImmutable::now('America/Chicago')->setTime(10, 30));

    visit(route('kiosk.calendar', ['format' => 'day'], absolute: false))
        ->resize(1280, 800)
        ->assertNoJavaScriptErrors()
        ->waitForText('Chopper dentist')
        ->assertPresent('[data-now-line]')
        ->assertScript(<<<'JS'
            (() => {
                const line = document.querySelector('[data-now-line]').getBoundingClientRect();
                const scroller = document.querySelector('[data-now-line]').closest('.overflow-y-auto');
                const box = scroller.getBoundingClientRect();

                return line.top >= box.top && line.bottom <= box.bottom;
            })()
            JS);
});

test('enter and space open a focused event', function (string $key) {
    $page = visit(route('kiosk.calendar', ['format' => 'day'], absolute: false))
        ->resize(1280, 800)
        ->waitForText('Chopper dentist');

    $page->script(<<<JS
        const event = [...document.querySelectorAll('[data-event-key]')].find((el) => el.textContent.includes('Chopper dentist'));
        event.focus();
        event.dispatchEvent(new KeyboardEvent('keydown', { key: '{$key}', bubbles: true, cancelable: true }));
        JS);

    $page->waitForText('Bring the insurance card.')
        ->assertNoJavaScriptErrors();
})->with(['Enter', ' ']);

test('day view moves on to the new day after midnight', function () {
    $this->travelTo(now()->subDay());

    $page = visit(route('kiosk.calendar', ['format' => 'day'], absolute: false))
        ->resize(1280, 800)
        ->waitForText(now('America/Chicago')->format('F j'))
        ->assertPresent('[data-now-line]');

    $this->travelBack();

    $page->script("Alpine.\$data(document.querySelector('[data-now-line]')).tick()");

    $page->waitForText(now('America/Chicago')->format('F j'))
        ->assertPresent('[data-now-line]')
        ->assertNoJavaScriptErrors();
});

test('day view tries the new day again when the midnight request fails', function () {
    $this->travelTo(now()->subDay());

    $page = visit(route('kiosk.calendar', ['format' => 'day'], absolute: false))
        ->resize(1280, 800)
        ->waitForText(now('America/Chicago')->format('F j'))
        ->assertPresent('[data-now-line]');

    $this->travelBack();

    $page->script(<<<'JS'
        window.realFetch = window.fetch;
        window.fetch = () => Promise.reject(new TypeError('offline'));
        Alpine.$data(document.querySelector('[data-now-line]')).tick();
        JS);

    $page->script(<<<'JS'
        window.fetch = window.realFetch;
        const nowLine = Alpine.$data(document.querySelector('[data-now-line]'));
        nowLine.rolloverTriedAt = 0;
        nowLine.tick();
        JS);

    $page->waitForText(now('America/Chicago')->format('F j'))
        ->assertPresent('[data-now-line]');
});
