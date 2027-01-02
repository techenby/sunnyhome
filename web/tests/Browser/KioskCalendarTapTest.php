<?php

use App\Models\CalendarFeed;
use App\Models\Team;
use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    Storage::fake();

    $this->team = Team::factory()->create(['timezone' => 'America/Chicago', 'screensaver_after' => 0, 'return_home_after' => 0]);
    $user = User::factory()->memberOf($this->team)->create();
    $this->feed = CalendarFeed::factory()->for($this->team)->create(['url' => 'https://example.com/family.ics', 'name' => 'Family']);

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

$qrPath = function (string $url): string {
    $svg = new Writer(new ImageRenderer(new RendererStyle(240, 1), new SvgImageBackEnd))->writeString($url);

    preg_match('~<path[^>]* d="([^"]+)"~', $svg, $match);

    return $match[1];
};

$openDialogs = "document.querySelectorAll('dialog[open]').length";

test('tapping an event shows its details with a QR code for its link', function () use ($qrPath) {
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
        ->assertScript("document.querySelector('[data-event-qr] svg path')?.getAttribute('d')", $qrPath('https://example.com/appointments/4821'))
        ->click('[data-event-details] [aria-label="Close"]')
        ->assertDontSee('Bring the insurance card.')
        ->click('Family movie night')
        ->waitForText('7:00 - 8:30 PM')
        ->waitForEvent('networkidle')
        ->assertScript("document.querySelector('[data-event-qr]').innerHTML", '')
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

                return scroller.scrollTop > 0
                    && scroller.scrollHeight > scroller.clientHeight
                    && document.scrollingElement.scrollTop === 0
                    && line.top >= box.top && line.bottom <= box.bottom
                    && line.top >= 0 && line.bottom <= window.innerHeight;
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

test('the screensaver closes the day sheet and the details on top of it', function () use ($openDialogs) {
    $page = visit(route('kiosk.calendar', ['format' => 'month'], absolute: false))
        ->resize(1920, 1080)
        ->waitForText('School drop-off')
        ->click('[data-day]')
        ->waitForText('Open in Day view')
        ->click('Family movie night')
        ->waitForText('7:00 - 8:30 PM')
        ->assertScript($openDialogs, 2);

    $page->script("window.dispatchEvent(new CustomEvent('kiosk-screensaver-shown'))");

    $page->assertScript($openDialogs, 0)
        ->assertNoJavaScriptErrors();
});

test('event details stack on the day sheet and close back to it', function () use ($openDialogs) {
    $sheetList = "document.querySelector('[data-day-sheet] .overflow-y-auto')";
    $peeksOut = <<<'JS'
        (() => {
            const sheet = document.querySelector('[data-day-sheet]').getBoundingClientRect();
            const details = document.querySelector('[data-event-details]').getBoundingClientRect();

            return sheet.left >= 0 && details.left - sheet.left >= 24;
        })()
        JS;

    $page = visit(route('kiosk.calendar', ['format' => 'month'], absolute: false))
        ->resize(1280, 480)
        ->waitForText('School drop-off')
        ->click('[data-day]')
        ->waitForText('Open in Day view');

    $page->script("{$sheetList}.scrollTop = 40");

    $page->click('Family movie night')
        ->waitForText('7:00 - 8:30 PM');

    // Clicking scrolls the tapped row into view first; remember where the sheet sits under the details
    $page->script("window.sheetScroll = {$sheetList}.scrollTop");

    $page->assertScript('window.sheetScroll > 0')
        ->assertScript($openDialogs, 2)
        ->assertPresent('[data-day-sheet][data-stacked]')
        ->assertScript($peeksOut)
        ->keys('[data-event-details]', 'Escape')
        ->assertMissing('[data-event-details]')
        ->assertScript($openDialogs, 1)
        ->assertPresent('[data-day-sheet]')
        ->assertMissing('[data-day-sheet][data-stacked]')
        ->assertScript("{$sheetList}.scrollTop === window.sheetScroll")
        ->click('Family movie night')
        ->waitForText('7:00 - 8:30 PM');

    // Tapping the sheet's edge showing beside the details lands on the details' backdrop
    $page->script(<<<'JS'
        const details = document.querySelector('[data-event-details]').getBoundingClientRect();
        document.elementFromPoint(details.left - 12, details.top + details.height / 2).click();
        JS);

    $page->assertMissing('[data-event-details]')
        ->assertScript($openDialogs, 1)
        ->assertPresent('[data-day-sheet]')
        ->assertScript("{$sheetList}.scrollTop === window.sheetScroll")
        ->click('[data-day-sheet] [aria-label="Close"]')
        ->assertScript($openDialogs, 0)
        ->assertNoJavaScriptErrors();
});

test('dialogs turn with a rotated kiosk', function (int $rotation) use ($openDialogs) {
    $this->team->update(['rotation' => $rotation]);

    $hitsItself = fn (string $selector): string => <<<JS
        (() => {
            const target = document.querySelector('{$selector}');
            const box = target.getBoundingClientRect();
            const hit = document.elementFromPoint(box.left + box.width / 2, box.top + box.height / 2);

            return box.left >= 0 && box.top >= 0 && box.right <= innerWidth && box.bottom <= innerHeight && target.contains(hit);
        })()
        JS;
    $turnsWithBody = "[...document.querySelectorAll('dialog[open]')].every((dialog) => new DOMMatrix(getComputedStyle(dialog).transform).toString() === new DOMMatrix(getComputedStyle(document.body).transform).toString())";

    $page = visit(route('kiosk.calendar', ['format' => 'month'], absolute: false))
        ->resize(1280, 800)
        ->waitForText('School drop-off')
        ->click('[data-day]')
        ->waitForText('Open in Day view')
        ->assertScript($turnsWithBody)
        ->assertScript($hitsItself('[data-day-sheet] [aria-label="Close"]'))
        ->click('Family movie night')
        ->waitForText('7:00 - 8:30 PM')
        ->assertScript($turnsWithBody)
        ->assertScript($hitsItself('[data-event-details]'))
        ->assertScript($hitsItself('[data-event-details] [aria-label="Close"]'))
        ->click('[data-event-details] [aria-label="Close"]')
        ->assertScript($openDialogs, 1)
        ->click('[data-day-sheet] [aria-label="Close"]')
        ->assertScript($openDialogs, 0)
        ->assertNoJavaScriptErrors();
})->with([0, 90, 180, 270]);

test('an open day sheet follows the calendar when it refreshes', function () use ($openDialogs) {
    $page = visit(route('kiosk.calendar', ['format' => 'month'], absolute: false))
        ->resize(1920, 1080)
        ->waitForText('School drop-off')
        ->click('[data-day]')
        ->waitForText('Family movie night');

    $this->travel(1)->minutes();
    $this->feed->fresh()->storeIcs(str_replace('Family movie night', 'Family game night', $this->feed->fresh()->storedIcs()));

    $page->script("window.dispatchEvent(new CustomEvent('kiosk-refresh'))");

    $page->waitForText('Family game night')
        ->assertDontSee('Family movie night')
        ->click('Family game night')
        ->waitForText('7:00 - 8:30 PM')
        ->assertSeeIn('[data-event-details]', 'Family game night')
        ->click('[data-event-details] [aria-label="Close"]');

    $this->travel(1)->minutes();
    $this->feed->fresh()->storeIcs(preg_replace('~BEGIN:VEVENT\s+UID:movie.*?END:VEVENT\s+~s', '', $this->feed->fresh()->storedIcs()));

    $page->script("window.dispatchEvent(new CustomEvent('kiosk-refresh'))");

    $page->waitForEvent('networkidle')
        ->assertScript($openDialogs, 0)
        ->assertDontSee('Family game night')
        ->assertNoJavaScriptErrors();
});

test('open details close when their event is gone after a refresh', function () use ($openDialogs) {
    $page = visit(route('kiosk.calendar', ['format' => 'day'], absolute: false))
        ->resize(1280, 800)
        ->waitForText('Chopper dentist')
        ->click('Chopper dentist')
        ->waitForText('Bring the insurance card.');

    $this->travel(1)->minutes();
    $this->feed->fresh()->storeIcs(preg_replace('~BEGIN:VEVENT\s+UID:dentist.*?END:VEVENT\s+~s', '', $this->feed->fresh()->storedIcs()));

    $page->script("window.dispatchEvent(new CustomEvent('kiosk-refresh'))");

    $page->waitForEvent('networkidle')
        ->assertScript($openDialogs, 0)
        ->assertNoJavaScriptErrors();
});

test('closing a dialog with its button forgets what it showed', function () {
    $page = visit(route('kiosk.calendar', ['format' => 'month'], absolute: false))
        ->resize(1920, 1080)
        ->waitForText('School drop-off')
        ->click('[data-day]')
        ->waitForText('Open in Day view')
        ->click('Chopper dentist')
        ->waitForText('Bring the insurance card.')
        ->waitForEvent('networkidle')
        ->click('[data-event-details] [aria-label="Close"]')
        ->assertMissing('[data-event-details]')
        ->assertScript("(() => { const data = Alpine.\$data(document.querySelector('[data-modal=\"calendar-event\"]')); return data.key === null && data.event === null && data.qr === ''; })()")
        ->click('[data-day-sheet] [aria-label="Close"]')
        ->assertMissing('[data-day-sheet]')
        ->assertScript("Alpine.\$data(document.querySelector('[data-modal=\"calendar-day\"]')).day", null);

    $this->travel(1)->minutes();
    $this->feed->fresh()->storeIcs(str_replace('https://example.com/appointments/4821', 'https://example.com/appointments/9999', $this->feed->fresh()->storedIcs()));

    $page->script("window.dispatchEvent(new CustomEvent('kiosk-refresh'))");

    $page->waitForEvent('networkidle')
        ->assertScript("document.querySelectorAll('dialog[open]').length", 0)
        ->assertScript("Alpine.\$data(document.querySelector('[data-modal=\"calendar-event\"]')).qr", '')
        ->assertNoJavaScriptErrors();
});
