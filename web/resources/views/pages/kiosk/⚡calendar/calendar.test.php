<?php

use App\Actions\Calendars\FetchCalendarEvents;
use App\Enums\Appearance;
use App\Enums\CalendarColor;
use App\Enums\CalendarEventStyle;
use App\Enums\CalendarView;
use App\Enums\TeamRole;
use App\Models\CalendarFeed;
use App\Models\KioskDevice;
use App\Models\Team;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    Storage::fake();
});

test('renders successfully', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->get(route('kiosk.calendar'))
        ->assertOk();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->assertOk();
})->group('smoke');

test('kiosk layout follows the team appearance setting', function () {
    $team = Team::factory()->create(['appearance' => Appearance::Dark]);
    $user = User::factory()->memberOf($team)->create();

    actingAs($user)
        ->get(route('kiosk.calendar'))
        ->assertSeeHtml('class="dark"')
        ->assertSeeHtml("const appearance = 'dark'")
        ->assertDontSeeHtml('flux.appearance');

    $team->update(['appearance' => Appearance::Light]);

    actingAs($user)
        ->get(route('kiosk.calendar'))
        ->assertDontSeeHtml('class="dark"')
        ->assertSeeHtml("const appearance = 'light'")
        ->assertDontSeeHtml('flux.appearance');

    $team->update(['appearance' => Appearance::System]);

    actingAs($user)
        ->get(route('kiosk.calendar'))
        ->assertDontSeeHtml('class="dark"')
        ->assertSeeHtml("const appearance = 'system'")
        ->assertDontSeeHtml('flux.appearance');
});

test('kiosk layout follows the team rotation setting', function () {
    $team = Team::factory()->create(['rotation' => 0]);
    $user = User::factory()->memberOf($team)->create();

    $html = actingAs($user)->get(route('kiosk.calendar'))->getContent();

    expect($html)->not->toMatch('/<body[^>]*data-rotation/');

    $team->update(['rotation' => 90]);

    $html = actingAs($user)->get(route('kiosk.calendar'))->getContent();

    expect($html)->toMatch('/<body[^>]*data-rotation="90"/');
});

test('can view events from feed', function () {
    Http::fake([
        'https://example.com/us-holidays.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:cinco-de-mayo
DTSTAMP:20260501T120000Z
DTSTART;VALUE=DATE:20260505
DTEND;VALUE=DATE:20260506
SUMMARY:Cinco de Mayo
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-05-08'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state([
            'url' => 'https://example.com/us-holidays.ics',
            'name' => 'US Holidays',
            'color' => CalendarColor::Green,
        ]))
        ->create();
    $user = User::factory()->memberOf($team)->create();

    Livewire::withQueryParams(['format' => 'week'])
        ->actingAs($user)
        ->test('pages::kiosk.calendar')
        ->assertSee('Cinco de Mayo')
        ->set('format', 'day')
        ->set('focusedDate', '2026-05-05')
        ->assertSee('Cinco de Mayo')
        ->set('format', 'month')
        ->assertSee('Cinco de Mayo');
});

test('can view and navigate a day calendar', function () {
    $this->travelTo(Date::parse('2026-05-08 12:00:00', 'America/Chicago'));

    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'day')
        ->assertSee('Friday')
        ->assertSee('May 8')
        ->call('previous')
        ->assertSee('Thursday')
        ->assertSee('May 7')
        ->call('current')
        ->assertSee('Friday')
        ->assertSee('May 8')
        ->call('next')
        ->assertSee('Saturday')
        ->assertSee('May 9');
});

test('day calendar shows hours and sizes timed events by duration', function () {
    Http::fake([
        'https://example.com/day-calendar.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:family-day
DTSTAMP:20260501T120000Z
DTSTART;VALUE=DATE:20260508
DTEND;VALUE=DATE:20260509
SUMMARY:Family Day
END:VEVENT
BEGIN:VEVENT
UID:morning-standup
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260508T090000
DTEND;TZID=America/Chicago:20260508T103000
SUMMARY:Morning Standup
LOCATION:Kitchen
END:VEVENT
BEGIN:VEVENT
UID:family-lunch
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260508T100000
DTEND;TZID=America/Chicago:20260508T130000
SUMMARY:Family Lunch
END:VEVENT
BEGIN:VEVENT
UID:evening-game
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260508T170000
DTEND;TZID=America/Chicago:20260508T190000
SUMMARY:Evening Game
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-05-08 12:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state([
            'url' => 'https://example.com/day-calendar.ics',
            'name' => 'Family Calendar',
            'color' => CalendarColor::Blue,
        ]))
        ->create();
    $user = User::factory()->memberOf($team)->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'day')
        ->assertSee('12 AM')
        ->assertSee('9 AM')
        ->assertSee('All day')
        ->assertSee('Family Day')
        ->assertSee('Morning Standup')
        ->assertSee('Family Lunch')
        ->assertSee('Evening Game')
        ->assertSee('Kitchen')
        ->assertSee('9:00 - 10:30 AM')
        ->assertSee('10:00 AM - 1:00 PM')
        ->assertSee('5:00 - 7:00 PM')
        ->assertSee('top: 37.5%', false)
        ->assertSee('height: 6.25%', false)
        ->assertSeeHtml('wire:key="calendar-timed-event-')
        ->assertSeeHtml('rounded-md p-2 text-sm pointer-events-auto absolute overflow-hidden')
        ->assertSeeHtml('<div class="font-medium leading-snug truncate">Morning Standup</div>');
});

test('day calendar puts overlapping events side by side', function () {
    Http::fake([
        'https://example.com/overlap-calendar.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:soccer
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260508T170000
DTEND;TZID=America/Chicago:20260508T180000
SUMMARY:Soccer Practice
END:VEVENT
BEGIN:VEVENT
UID:piano
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260508T170000
DTEND;TZID=America/Chicago:20260508T173000
SUMMARY:Piano Lesson
END:VEVENT
BEGIN:VEVENT
UID:dinner
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260508T190000
DTEND;TZID=America/Chicago:20260508T200000
SUMMARY:Dinner
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-05-08 12:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state(['url' => 'https://example.com/overlap-calendar.ics']))
        ->create();
    $user = User::factory()->memberOf($team)->create();

    $component = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'day');

    expect(collect($component->get('dayTimedEvents'))->mapWithKeys(fn (array $event): array => [
        $event['title'] => [$event['timeline_left'], $event['timeline_width']],
    ])->all())->toEqual([
        'Soccer Practice' => [0, 50],
        'Piano Lesson' => [50, 50],
        'Dinner' => [0, 100],
    ]);

    $component->assertSee('left: 50%; width: calc(50% - 0.25rem)', false);
});

test('day calendar reuses a free column for a later overlapping event', function () {
    Http::fake([
        'https://example.com/columns-calendar.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:long
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260508T090000
DTEND;TZID=America/Chicago:20260508T120000
SUMMARY:Long Meeting
END:VEVENT
BEGIN:VEVENT
UID:early
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260508T090000
DTEND;TZID=America/Chicago:20260508T100000
SUMMARY:Early Call
END:VEVENT
BEGIN:VEVENT
UID:late
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260508T103000
DTEND;TZID=America/Chicago:20260508T113000
SUMMARY:Late Call
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-05-08 12:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state(['url' => 'https://example.com/columns-calendar.ics']))
        ->create();
    $user = User::factory()->memberOf($team)->create();

    $events = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'day')
        ->get('dayTimedEvents');

    expect(collect($events)->mapWithKeys(fn (array $event): array => [
        $event['title'] => [$event['timeline_left'], $event['timeline_width']],
    ])->all())->toEqual([
        'Long Meeting' => [0, 50],
        'Early Call' => [50, 50],
        'Late Call' => [50, 50],
    ]);
});

$fourDayTrip = <<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:lake-trip
DTSTAMP:20260501T120000Z
DTSTART;VALUE=DATE:20260512
DTEND;VALUE=DATE:20260516
SUMMARY:Lake Trip
END:VEVENT
BEGIN:VEVENT
UID:overnight
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260508T200000
DTEND;TZID=America/Chicago:20260509T020000
SUMMARY:Sleepover
END:VEVENT
END:VCALENDAR
ICS;

test('week and month calendars show an event on every day it spans', function (string $format, string $days) use ($fourDayTrip) {
    Http::fake(['https://example.com/trip-calendar.ics' => Http::response($fourDayTrip)]);

    $this->travelTo(Date::parse('2026-05-13 12:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state(['url' => 'https://example.com/trip-calendar.ics']))
        ->create(['week_start' => 0]);
    $user = User::factory()->memberOf($team)->create();

    $grid = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', $format)
        ->get($days);

    $daysWith = fn (string $title): array => collect($grid)
        ->filter(fn (array $day): bool => collect($day['events'])->contains('title', $title))
        ->map(fn (array $day): string => $day['date']->toDateString())
        ->values()
        ->all();

    expect($daysWith('Lake Trip'))->toBe(['2026-05-12', '2026-05-13', '2026-05-14', '2026-05-15']);

    if ($format === 'month') {
        expect($daysWith('Sleepover'))->toBe(['2026-05-08', '2026-05-09']);
    }
})->with([
    'week' => ['week', 'weekDays'],
    'month' => ['month', 'monthDays'],
]);

test('week calendar shows an event that started the week before', function () use ($fourDayTrip) {
    Http::fake(['https://example.com/trip-calendar.ics' => Http::response($fourDayTrip)]);

    $this->travelTo(Date::parse('2026-05-10 12:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state(['url' => 'https://example.com/trip-calendar.ics']))
        ->create(['week_start' => 6]);
    $user = User::factory()->memberOf($team)->create();

    $days = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'week')
        ->get('weekDays');

    expect(collect($days)->first()['date']->toDateString())->toBe('2026-05-09')
        ->and(collect($days)->first()['events'])->toHaveCount(1)
        ->and(collect($days)->first()['events'][0]['title'])->toBe('Sleepover');
});

test('events that cross midnight say which part falls on each day', function () {
    Http::fake([
        'https://example.com/overnight-calendar.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:sleepover
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260508T200000
DTEND;TZID=America/Chicago:20260509T020000
SUMMARY:Sleepover
END:VEVENT
BEGIN:VEVENT
UID:road-trip
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260505T170000
DTEND;TZID=America/Chicago:20260507T100000
SUMMARY:Road Trip
END:VEVENT
BEGIN:VEVENT
UID:fair
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260503T090000
DTEND;TZID=America/Chicago:20260504T090000
SUMMARY:Fair
END:VEVENT
BEGIN:VEVENT
UID:party
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260504T170000
DTEND;TZID=America/Chicago:20260505T230000
SUMMARY:Party
END:VEVENT
BEGIN:VEVENT
UID:late-show
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260506T220000
DTEND;TZID=America/Chicago:20260507T000000
SUMMARY:Late Show
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-05-06 12:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state(['url' => 'https://example.com/overnight-calendar.ics']))
        ->create(['week_start' => 0]);
    $user = User::factory()->memberOf($team)->create();

    $component = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'week');

    $labels = collect($component->get('weekDays'))
        ->flatMap(fn (array $day): array => collect($day['events'])
            ->map(fn (array $event): string => $day['date']->format('D') . ' ' . $event['title'] . ': ' . $component->instance()->eventTimeRange($event, $day['date']))
            ->all())
        ->all();

    expect($labels)->toBe([
        'Sun Fair: From 9:00 AM',
        'Mon Fair: Until 9:00 AM',
        'Mon Party: From 5:00 PM',
        'Tue Party: Until 11:00 PM',
        'Tue Road Trip: From 5:00 PM',
        'Wed Road Trip: All day',
        'Wed Late Show: 10:00 PM - 12:00 AM',
        'Thu Road Trip: Until 10:00 AM',
        'Fri Sleepover: 8:00 PM - 2:00 AM',
        'Sat Sleepover: Until 2:00 AM',
    ]);

    $component->assertSee('From 5:00 PM')->assertSee('Until 2:00 AM');
});

test('can go to the next and previous weeks', function () {
    $this->travelTo(Date::parse('2026-05-08'));

    $user = User::factory()->create();

    Livewire::withQueryParams(['format' => 'week'])
        ->actingAs($user)
        ->test('pages::kiosk.calendar')
        ->assertSeeInOrder([
            'calendar-day-2026-05-03', 'calendar-day-2026-05-04', 'calendar-day-2026-05-05', 'calendar-day-2026-05-06', 'calendar-day-2026-05-07', 'calendar-day-2026-05-08', 'calendar-day-2026-05-09',
        ])
        ->call('previous')
        ->assertSeeInOrder([
            'calendar-day-2026-04-26', 'calendar-day-2026-04-27', 'calendar-day-2026-04-28', 'calendar-day-2026-04-29', 'calendar-day-2026-04-30', 'calendar-day-2026-05-01', 'calendar-day-2026-05-02',
        ])
        ->call('current')
        ->assertSeeInOrder([
            'calendar-day-2026-05-03', 'calendar-day-2026-05-04', 'calendar-day-2026-05-05', 'calendar-day-2026-05-06', 'calendar-day-2026-05-07', 'calendar-day-2026-05-08', 'calendar-day-2026-05-09',
        ])
        ->call('next')
        ->assertSeeInOrder([
            'calendar-day-2026-05-10', 'calendar-day-2026-05-11', 'calendar-day-2026-05-12', 'calendar-day-2026-05-13', 'calendar-day-2026-05-14', 'calendar-day-2026-05-15', 'calendar-day-2026-05-16',
        ]);
});

test('can view and navigate a month calendar', function () {
    $this->travelTo(Date::parse('2026-05-15'));

    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'month')
        ->assertSeeInOrder([
            'calendar-day-2026-04-26', 'calendar-day-2026-04-27', 'calendar-day-2026-04-28', 'calendar-day-2026-04-29', 'calendar-day-2026-04-30', 'calendar-day-2026-05-01', 'calendar-day-2026-05-02',
            'calendar-day-2026-05-03', 'calendar-day-2026-05-04', 'calendar-day-2026-05-05', 'calendar-day-2026-05-06', 'calendar-day-2026-05-07', 'calendar-day-2026-05-08', 'calendar-day-2026-05-09',
            'calendar-day-2026-05-31', 'calendar-day-2026-06-01', 'calendar-day-2026-06-02', 'calendar-day-2026-06-03', 'calendar-day-2026-06-04', 'calendar-day-2026-06-05', 'calendar-day-2026-06-06',
        ])
        ->call('previous')
        ->assertSeeInOrder([
            'calendar-day-2026-03-29', 'calendar-day-2026-03-30', 'calendar-day-2026-03-31', 'calendar-day-2026-04-01', 'calendar-day-2026-04-02', 'calendar-day-2026-04-03', 'calendar-day-2026-04-04',
        ])
        ->call('current')
        ->assertSeeInOrder([
            'calendar-day-2026-04-26', 'calendar-day-2026-04-27', 'calendar-day-2026-04-28', 'calendar-day-2026-04-29', 'calendar-day-2026-04-30', 'calendar-day-2026-05-01', 'calendar-day-2026-05-02',
        ])
        ->call('next')
        ->assertSeeInOrder([
            'calendar-day-2026-05-31', 'calendar-day-2026-06-01', 'calendar-day-2026-06-02', 'calendar-day-2026-06-03', 'calendar-day-2026-06-04', 'calendar-day-2026-06-05', 'calendar-day-2026-06-06',
        ]);
});

test('month calendar labels the month being viewed', function () {
    $this->travelTo(Date::parse('2026-11-18'));

    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'month')
        ->assertSee('November 2026')
        ->call('previous')
        ->assertSee('October 2026')
        ->assertDontSee('November 2026')
        ->call('next')
        ->call('next')
        ->assertSee('December 2026')
        ->assertDontSee('November 2026')
        ->call('next')
        ->assertSee('January 2027')
        ->assertDontSee('December 2026')
        ->set('format', 'week')
        ->assertSee('Jan 17')
        ->assertDontSee('January 2027')
        ->assertDontSee('November 2026')
        ->set('format', 'day')
        ->assertSee('January 17')
        ->assertDontSee('January 2027')
        ->assertDontSee('November 2026');
});

test('month calendar shows two events, then the rest of the day in a sheet', function () {
    Http::fake([
        'https://example.com/month-calendar.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:first-event
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260515T090000
DTEND;TZID=America/Chicago:20260515T100000
SUMMARY:First Event
END:VEVENT
BEGIN:VEVENT
UID:second-event
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260515T110000
DTEND;TZID=America/Chicago:20260515T120000
SUMMARY:Second Event
END:VEVENT
BEGIN:VEVENT
UID:third-event
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260515T130000
DTEND;TZID=America/Chicago:20260515T140000
SUMMARY:Third Event
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-05-15 12:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state([
            'url' => 'https://example.com/month-calendar.ics',
            'name' => 'Family Calendar',
            'color' => CalendarColor::Blue,
        ]))
        ->create();
    $user = User::factory()->memberOf($team)->create();

    $component = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'month')
        ->assertSee('First Event')
        ->assertSee('Second Event')
        ->assertSee('+1 more')
        ->assertSeeHtml('data-day="2026-05-15"')
        ->assertSeeHtml('data-modal="calendar-day"');

    $index = $component->get('calendarIndex');
    $sheet = $index['days']['2026-05-15'];

    expect($index['days'])->toHaveCount(1)
        ->and($sheet)->toMatchArray([
            'weekday' => 'Friday · Today',
            'title' => 'May 15',
            'count' => '3 events',
            'today' => true,
            'calendar' => ['name' => 'All on Family Calendar', 'color' => CalendarColor::Blue->value],
        ])
        ->and(collect($sheet['groups'])->map(fn (array $group): array => [
            $group['label'],
            collect($group['rows'])->map(fn (array $row): array => [$index['events'][$row['key']]['title'], $row['time'], $row['until']])->all(),
        ])->all())->toBe([
            ['Morning', [['First Event', '9:00 AM', 'to 10:00 AM'], ['Second Event', '11:00 AM', 'to 12:00 PM']]],
            ['Afternoon', [['Third Event', '1:00 PM', 'to 2:00 PM']]],
        ]);

    $component->call('openDay', '2026-05-15')
        ->assertSet('format', 'day')
        ->assertSet('chosenFormat', 'day')
        ->assertSet('focusedDate', '2026-05-15')
        ->assertSee('Third Event');
});

test('shows a warning banner when a feed fails to load', function () {
    Http::fake([
        'https://example.com/good.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:morning-standup
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260508T090000
DTEND;TZID=America/Chicago:20260508T103000
SUMMARY:Morning Standup
END:VEVENT
END:VCALENDAR
ICS),
        'https://example.com/broken.ics' => Http::response('<!DOCTYPE html>Unauthorized', 401),
    ]);

    $this->travelTo(Date::parse('2026-05-08 12:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(
            CalendarFeed::factory()
                ->count(2)
                ->sequence([
                    'url' => 'https://example.com/good.ics',
                    'name' => 'Family Calendar',
                    'color' => CalendarColor::Blue,
                ], [
                    'url' => 'https://example.com/broken.ics',
                    'name' => 'Work Calendar',
                    'color' => CalendarColor::Red,
                ])
        )
        ->create();
    $user = User::factory()->memberOf($team)->create();

    Livewire::withQueryParams(['format' => 'week'])
        ->actingAs($user)
        ->test('pages::kiosk.calendar')
        ->assertSee("Couldn't update Work Calendar.")
        ->assertSee('Open SunnyHome on your phone or computer')
        ->assertSee('Morning Standup');

    expect($team->calendarFeeds()->firstWhere('name', 'Work Calendar')->isFailing())->toBeTrue()
        ->and($team->calendarFeeds()->firstWhere('name', 'Family Calendar')->isFailing())->toBeFalse();
});

test('does not show a warning banner when all feeds load', function () {
    Http::fake([
        'https://example.com/good.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
END:VCALENDAR
ICS),
    ]);

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state([
            'url' => 'https://example.com/good.ics',
            'name' => 'Family Calendar',
            'color' => CalendarColor::Blue,
        ]))
        ->create();
    $user = User::factory()->memberOf($team)->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->assertDontSee("Couldn't update");
});

test('can hide feed from calendar', function () {
    Http::fake([
        'https://example.com/us.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:st-patricks-day
DTSTAMP:20260301T120000Z
DTSTART;VALUE=DATE:20260317
DTEND;VALUE=DATE:20260318
SUMMARY:St. Patrick's Day
END:VEVENT
END:VCALENDAR
ICS),
        'https://example.com/br.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:autonomia-do-estado
DTSTAMP:20260301T120000Z
DTSTART;VALUE=DATE:20260318
DTEND;VALUE=DATE:20260319
SUMMARY:Autonomia do Estado
END:VEVENT
BEGIN:VEVENT
UID:dia-de-sao-jose
DTSTAMP:20260301T120000Z
DTSTART;VALUE=DATE:20260319
DTEND;VALUE=DATE:20260320
SUMMARY:Dia de São José
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-03-20'));

    $team = Team::factory()
        ->has(
            CalendarFeed::factory()
                ->count(2)
                ->sequence([
                    'url' => 'https://example.com/us.ics',
                    'name' => 'US Holidays',
                    'color' => CalendarColor::Green,
                ], [
                    'url' => 'https://example.com/br.ics',
                    'name' => 'Brazilian Holidays',
                    'color' => CalendarColor::Blue,
                ])
        )
        ->create();
    $user = User::factory()->memberOf($team)->create();
    [$brazilianHolidays, $usHolidays] = $team->calendarFeeds()->orderBy('name')->get();

    Livewire::withQueryParams(['format' => 'week'])
        ->actingAs($user)
        ->test('pages::kiosk.calendar')
        ->assertSet('selectedFeeds', [$brazilianHolidays->id, $usHolidays->id])
        ->assertSeeInOrder([
            'calendar-day-2026-03-17', "St. Patrick's Day",
            'calendar-day-2026-03-18', 'Autonomia do Estado',
            'calendar-day-2026-03-19', 'Dia de São José',
        ])
        ->set('selectedFeeds', [$usHolidays->id])
        ->assertSeeInOrder([
            'calendar-day-2026-03-17', "St. Patrick's Day",
            'calendar-day-2026-03-18', // 'Autonomia do Estado',
            'calendar-day-2026-03-19', // 'Dia de São José'
        ])
        ->assertDontSee(['Autonomia do Estado', 'Dia de São José']);
});

$pairKioskToFirstTeam = function (): array {
    $user = User::factory()->create();
    $teamA = $user->currentTeam;
    $teamB = Team::factory()->create();
    $user->teams()->attach($teamB, ['role' => TeamRole::Member]);
    $device = KioskDevice::factory()->paired($user, $teamA)->create();

    session(['kiosk_device_id' => $device->id]);

    return [$user, $teamA, $teamB];
};

test('a kiosk keeps showing its own team calendars after the user switches teams elsewhere', function () use ($pairKioskToFirstTeam) {
    Http::fake(['*' => Http::response('', 200)]);
    [$user, $teamA, $teamB] = $pairKioskToFirstTeam();
    $kitchen = CalendarFeed::factory()->for($teamA)->create(['name' => 'Kitchen']);
    CalendarFeed::factory()->for($teamB)->create(['name' => 'Office']);

    $user->switchTeam($teamB);

    $component = Livewire::actingAs($user->fresh())->test('pages::kiosk.calendar');

    expect($component->get('feeds')->pluck('id')->all())->toBe([$kitchen->id])
        ->and($component->get('selectedFeeds'))->toBe([$kitchen->id]);
});

test('opens on the team calendar view', function (CalendarView $view) {
    $team = Team::factory()->create(['calendar_view' => $view]);
    $user = User::factory()->memberOf($team)->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->assertSet('format', $view->value);
})->with([CalendarView::Day, CalendarView::Week, CalendarView::Month]);

test('automatic leaves the view for the display to pick by its width', function () {
    $team = Team::factory()->create(['calendar_view' => CalendarView::Automatic]);
    $user = User::factory()->memberOf($team)->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->assertSet('format', '')
        ->assertSeeHtml("matchMedia('(min-width: 80rem)')")
        ->call('pickAutomaticView', true)
        ->assertSet('format', 'month')
        ->assertSet('chosenFormat', '')
        ->assertDontSeeHtml("matchMedia('(min-width: 80rem)')");

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->call('pickAutomaticView', false)
        ->assertSet('format', 'week')
        ->assertSet('chosenFormat', '');
});

test('the automatic pick does not replace a view already showing', function () {
    $team = Team::factory()->create(['calendar_view' => CalendarView::Day]);
    $user = User::factory()->memberOf($team)->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->call('pickAutomaticView', true)
        ->assertSet('format', 'day');
});

test('only a view picked on the calendar goes in the address', function () {
    $team = Team::factory()->create(['calendar_view' => CalendarView::Month]);
    $user = User::factory()->memberOf($team)->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->assertSet('format', 'month')
        ->assertSet('chosenFormat', '')
        ->set('format', 'day')
        ->assertSet('chosenFormat', 'day');
});

test('a view in the address wins over the team view', function () {
    $team = Team::factory()->create(['calendar_view' => CalendarView::Month]);
    $user = User::factory()->memberOf($team)->create();

    Livewire::withQueryParams(['format' => 'day'])
        ->actingAs($user)
        ->test('pages::kiosk.calendar')
        ->assertSet('format', 'day');

    Livewire::withQueryParams(['format' => 'year'])
        ->actingAs($user)
        ->test('pages::kiosk.calendar')
        ->assertSet('format', 'month')
        ->assertSet('chosenFormat', '');
});

test('events follow the team event style', function (CalendarEventStyle $eventStyle) {
    Http::fake([
        'https://example.com/us-holidays.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:cinco-de-mayo
DTSTAMP:20260501T120000Z
DTSTART;VALUE=DATE:20260505
DTEND;VALUE=DATE:20260506
SUMMARY:Cinco de Mayo
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-05-05 12:00'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state([
            'url' => 'https://example.com/us-holidays.ics',
            'color' => CalendarColor::Green,
        ]))
        ->create(['calendar_view' => CalendarView::Week, 'calendar_event_style' => $eventStyle]);
    $user = User::factory()->memberOf($team)->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->assertSeeHtml('data-event-style="' . $eventStyle->value . '"')
        ->assertSeeHtml('--event-color: #16a34a')
        ->set('format', 'month')
        ->assertSeeHtml('data-event-style="' . $eventStyle->value . '"')
        ->set('format', 'day')
        ->assertSeeHtml('data-event-style="' . $eventStyle->value . '"');
})->with(CalendarEventStyle::cases());

test('tapping an event opens its details', function () {
    Http::fake([
        'https://example.com/family.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:dentist
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260515T100000
DTEND;TZID=America/Chicago:20260515T113000
SUMMARY:Dentist
LOCATION:Drum Kingdom Dental
DESCRIPTION:Bring the insurance card.
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-05-15 08:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state([
            'url' => 'https://example.com/family.ics',
            'name' => 'Family',
            'color' => CalendarColor::Orange,
        ]))
        ->create();
    $user = User::factory()->memberOf($team)->create();

    $component = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'day')
        ->assertSeeHtml('data-modal="calendar-event"')
        ->assertSeeHtml('data-event-key="');

    $event = $component->get('dayTimedEvents')[0];

    $index = $component->get('calendarIndex');
    $indexed = $index['events'][$event['key']];
    $details = $component->instance()->eventDetails($event);

    expect($index['events'])->toHaveCount(1)
        ->and($indexed)->toMatchArray(Arr::except($details, ['description', 'calendar', 'color']))
        ->and($index['feeds'][$indexed['feed']])->toBe(Arr::only($details, ['calendar', 'color']))
        ->and($index['notes'][$indexed['notes']])->toBe($details['description'])
        ->and($index['looks'][$indexed['look']])->toMatchArray(['look' => 'stripe'])
        ->toHaveKeys(['class', 'style']);

    expect($component->instance()->eventDetails($event))->toBe([
        'title' => 'Dentist',
        'when' => '10:00 - 11:30 AM',
        'date' => 'Friday, May 15 · 1 hour 30 minutes',
        'calendar' => 'Family',
        'color' => CalendarColor::Orange->value,
        'location' => 'Drum Kingdom Dental',
        'description' => 'Bring the insurance card.',
    ]);
});

test('event details say when all-day and overnight events happen', function () {
    $this->travelTo(Date::parse('2026-05-15 08:00:00', 'America/Chicago'));

    $user = User::factory()->create();
    $component = Livewire::actingAs($user)->test('pages::kiosk.calendar')->instance();
    $at = fn (string $time) => CarbonImmutable::parse($time, 'America/Chicago');
    $event = fn (array $event) => [
        'feed_id' => 1,
        'feed_name' => 'Family',
        'feed_color' => '#ea580c',
        'title' => 'Event',
        'location' => null,
        'ends_at' => null,
        'all_day' => false,
        ...$event,
    ];

    expect($component->eventDetails($event(['starts_at' => $at('2026-05-18'), 'ends_at' => $at('2026-05-22'), 'all_day' => true])))
        ->toMatchArray(['when' => 'All day', 'date' => 'Monday, May 18 – Thursday, 21'])
        ->and($component->eventDetails($event(['starts_at' => $at('2026-05-18'), 'ends_at' => $at('2026-05-19'), 'all_day' => true])))
        ->toMatchArray(['when' => 'All day', 'date' => 'Monday, May 18'])
        ->and($component->eventDetails($event(['starts_at' => $at('2026-05-15 22:00'), 'ends_at' => $at('2026-05-16 02:00')])))
        ->toMatchArray(['when' => 'Fri, May 15, 10:00 PM – Sat, May 16, 2:00 AM', 'date' => null])
        ->and($component->eventDetails($event(['starts_at' => $at('2026-05-15 10:00'), 'ends_at' => $at('2026-05-15 10:00')])))
        ->toMatchArray(['when' => '10:00 AM', 'date' => 'Friday, May 15'])
        ->and($component->eventTimeRange($event(['starts_at' => $at('2026-05-15 10:00'), 'ends_at' => $at('2026-05-15 10:00')]), $at('2026-05-15')))
        ->toBe('10:00 AM')
        ->and($component->eventDetails($event(['starts_at' => $at('2026-05-15 22:00')])))
        ->toMatchArray(['when' => '10:00 PM', 'date' => 'Friday, May 15', 'description' => null]);
});

test('day view marks the current time and opens near it', function () {
    $this->travelTo(Date::parse('2026-05-15 21:36:00', 'America/Chicago'));

    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'day')
        ->assertSet('dayNowMinutes', 21 * 60 + 36)
        ->assertSet('dayScrollMinutes', 19 * 60 + 36)
        ->assertSeeHtml('data-now-line')
        ->assertSee('9:36 PM')
        ->call('next')
        ->assertSet('dayNowMinutes', null)
        ->assertSet('dayScrollMinutes', 7 * 60)
        ->assertDontSeeHtml('data-now-line');
});

test('day view opens other days an hour before their first event', function () {
    Http::fake([
        'https://example.com/family.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:practice
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260516T170000
DTEND;TZID=America/Chicago:20260516T180000
SUMMARY:Soccer practice
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-05-15 08:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state(['url' => 'https://example.com/family.ics']))
        ->create();
    $user = User::factory()->memberOf($team)->create();

    Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'day')
        ->call('next')
        ->assertSet('dayScrollMinutes', 16 * 60);
});

test('day view keeps wall clock time on daylight saving days', function () {
    Http::fake([
        'https://example.com/family.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:pancakes
DTSTAMP:20260301T120000Z
DTSTART;TZID=America/Chicago:20260308T090000
DTEND;TZID=America/Chicago:20260308T100000
SUMMARY:Pancakes
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-03-08 10:30:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state(['url' => 'https://example.com/family.ics']))
        ->create();
    $user = User::factory()->memberOf($team)->create();

    $component = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'day')
        ->assertSet('dayNowMinutes', 10 * 60 + 30);

    expect($component->get('dayTimedEvents')[0])
        ->timeline_starts->toBe(9 * 60)
        ->timeline_ends->toBe(10 * 60);
});

test('events with the same title and time keep their own details', function () {
    Http::fake([
        'https://example.com/family.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:practice-luffy
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260515T170000
DTEND;TZID=America/Chicago:20260515T180000
SUMMARY:Practice
LOCATION:Field 1
END:VEVENT
BEGIN:VEVENT
UID:practice-chopper
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260515T170000
DTEND;TZID=America/Chicago:20260515T180000
SUMMARY:Practice
LOCATION:Field 2
END:VEVENT
BEGIN:VEVENT
UID:dinner
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260515T190000
DTEND;TZID=America/Chicago:20260515T200000
SUMMARY:Dinner
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-05-15 08:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state(['url' => 'https://example.com/family.ics']))
        ->create();
    $user = User::factory()->memberOf($team)->create();

    $component = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'day');

    expect(collect($component->get('calendarIndex')['events'])->pluck('location')->sort()->values()->all())
        ->toBe([null, 'Field 1', 'Field 2']);

    $index = $component->set('format', 'month')->get('calendarIndex');
    $keys = collect($index['days']['2026-05-15']['groups'])->flatMap(fn (array $group): array => array_column($group['rows'], 'key'));

    expect($keys)->toHaveCount(3)
        ->and($keys->unique())->toHaveCount(3);
});

test('a calendar showing today moves to the new day on its next refresh', function (string $format) {
    $this->travelTo(Date::parse('2026-05-15 23:59:30', 'America/Chicago'));

    $user = User::factory()->create();

    $component = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', $format)
        ->assertSet('focusedDate', '2026-05-15');

    $this->travelTo(Date::parse('2026-05-16 00:00:05', 'America/Chicago'));

    $component->call('$refresh')
        ->assertSet('focusedDate', '2026-05-16')
        ->assertSet('renderedOn', '2026-05-16');
})->with(['day', 'week', 'month']);

test('a calendar showing another day stays there after midnight', function () {
    $this->travelTo(Date::parse('2026-05-15 23:59:30', 'America/Chicago'));

    $user = User::factory()->create();

    $component = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'day')
        ->call('next')
        ->assertSet('focusedDate', '2026-05-16');

    $this->travelTo(Date::parse('2026-05-16 00:00:05', 'America/Chicago'));

    $component->call('$refresh')
        ->call('previous')
        ->assertSet('focusedDate', '2026-05-15');
});

test('events without a uid keep their own details', function () {
    Http::fake([
        'https://example.com/family.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260515T170000
DTEND;TZID=America/Chicago:20260515T180000
SUMMARY:Practice
DESCRIPTION:Notes A
END:VEVENT
BEGIN:VEVENT
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260515T170000
DTEND;TZID=America/Chicago:20260515T190000
SUMMARY:Practice
DESCRIPTION:Notes B
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-05-15 08:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state(['url' => 'https://example.com/family.ics']))
        ->create();
    $user = User::factory()->memberOf($team)->create();

    $component = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'day');

    $index = $component->get('calendarIndex');

    expect(collect($index['events'])->map(fn (array $event): string => $index['notes'][$event['notes']])->sort()->values()->all())
        ->toBe(['Notes A', 'Notes B']);
});

test('day view keeps the real length of an event across the repeated autumn hour', function () {
    Http::fake([
        'https://example.com/family.ics' => Http::response(<<<'ICS'
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:night-feed
DTSTAMP:20261001T120000Z
DTSTART:20261101T063000Z
DTEND:20261101T071500Z
SUMMARY:Night feed
END:VEVENT
END:VCALENDAR
ICS),
    ]);

    $this->travelTo(Date::parse('2026-11-01 08:00:00', 'America/Chicago'));

    $team = Team::factory()
        ->has(CalendarFeed::factory()->state(['url' => 'https://example.com/family.ics']))
        ->create();
    $user = User::factory()->memberOf($team)->create();

    $event = Livewire::actingAs($user)
        ->test('pages::kiosk.calendar')
        ->set('format', 'day')
        ->get('dayTimedEvents')[0];

    expect($event)
        ->timeline_starts->toBe(90)
        ->timeline_ends->toBe(135);
});

test('a moved occurrence keeps its own details when it lands on another occurrence', function () {
    $ics = fn (string $movedNotes): string => <<<ICS
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:practice
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260501T170000
DTEND;TZID=America/Chicago:20260501T180000
RRULE:FREQ=WEEKLY
SUMMARY:Practice
DESCRIPTION:Weekly notes
END:VEVENT
BEGIN:VEVENT
UID:practice
DTSTAMP:20260501T120000Z
RECURRENCE-ID;TZID=America/Chicago:20260508T170000
DTSTART;TZID=America/Chicago:20260515T170000
DTEND;TZID=America/Chicago:20260515T180000
SUMMARY:Practice (moved)
DESCRIPTION:{$movedNotes}
END:VEVENT
END:VCALENDAR
ICS;

    $this->travelTo(Date::parse('2026-05-15 08:00:00', 'America/Chicago'));

    $team = Team::factory()->create();
    $feed = CalendarFeed::factory()->for($team)->withIcs($ics('Moved notes'))->create();
    $user = User::factory()->memberOf($team)->create();

    $notesByTitle = function () use ($user): array {
        $component = Livewire::actingAs($user)->test('pages::kiosk.calendar')->set('format', 'day');
        $index = $component->get('calendarIndex');
        $keys = collect($component->get('dayTimedEvents'))->pluck('key');

        expect($keys)->toHaveCount(2)
            ->and($keys->unique())->toHaveCount(2)
            ->and(array_keys($index['events']))->toEqualCanonicalizing($keys->all());

        $component->assertSeeHtml('wire:key="calendar-timed-event-' . $keys[0] . '"')
            ->assertSeeHtml('wire:key="calendar-timed-event-' . $keys[1] . '"');

        return collect($index['events'])
            ->mapWithKeys(fn (array $event): array => [$event['title'] => $index['notes'][$event['notes']]])
            ->sortKeys()
            ->all();
    };

    expect($notesByTitle())->toBe(['Practice' => 'Weekly notes', 'Practice (moved)' => 'Moved notes']);

    // Served from the cache: the stored feed no longer parses, so only cached events can show
    Storage::put($feed->icsPath(), 'not a calendar');

    expect($notesByTitle())->toBe(['Practice' => 'Weekly notes', 'Practice (moved)' => 'Moved notes']);

    $this->travel(1)->minutes();
    $feed->fresh()->storeIcs($ics('Moved again'));

    expect($notesByTitle())->toBe(['Practice' => 'Weekly notes', 'Practice (moved)' => 'Moved again']);
});

test('a recurring event sends its notes once however many times it repeats', function () {
    $notes = str_repeat('Bring the long list of things. ', 66);
    $events = collect(range(1, 8))->map(fn (int $i): string => <<<ICS
BEGIN:VEVENT
UID:daily-{$i}
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260401T0{$i}0000
DTEND;TZID=America/Chicago:20260401T0{$i}3000
RRULE:FREQ=DAILY
SUMMARY:Daily {$i}
DESCRIPTION:{$i} {$notes}
END:VEVENT
ICS)->implode("\n");

    $this->travelTo(Date::parse('2026-05-15 08:00:00', 'America/Chicago'));

    $team = Team::factory()->create();
    CalendarFeed::factory()->for($team)->withIcs("BEGIN:VCALENDAR\nVERSION:2.0\nPRODID:-//Sunny//Tests//EN\n{$events}\nEND:VCALENDAR\n")->create();
    $user = User::factory()->memberOf($team)->create();

    $component = Livewire::actingAs($user)->test('pages::kiosk.calendar')->set('format', 'month');
    $index = $component->get('calendarIndex');
    $html = $component->html();

    expect(mb_strlen($notes))->toBeGreaterThan(2000)
        ->and($index['events'])->toHaveCount(8 * 42)
        ->and($index['notes'])->toHaveCount(8)
        ->and($index['looks'])->toHaveCount(1)
        ->and(collect($index['notes'])->every(fn (string $note): bool => mb_strlen($note) <= FetchCalendarEvents::NOTES_LIMIT + 1))->toBeTrue()
        // Eight 2 KB notes copied into all 336 occurrences would be over 700 KB on their own
        ->and(strlen(json_encode($index, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)))->toBeLessThan(120_000)
        ->and(preg_match('~data-calendar-index="([^"]*)"~', $html, $match))->toBe(1)
        ->and(strlen($match[1]))->toBeLessThan(200_000);
});

test('more feeds do not mean more queries', function () {
    $this->travelTo(Date::parse('2026-05-15 08:00:00', 'America/Chicago'));

    $team = Team::factory()->create();
    $user = User::factory()->memberOf($team)->create(['email' => 'luffy@example.com']);
    $addFeed = fn (int $i) => CalendarFeed::factory()->for($team)->withIcs(<<<ICS
BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Sunny//Tests//EN
BEGIN:VEVENT
UID:meeting-{$i}
DTSTAMP:20260501T120000Z
DTSTART;TZID=America/Chicago:20260515T1{$i}0000
DTEND;TZID=America/Chicago:20260515T1{$i}3000
SUMMARY:Meeting {$i}
ATTENDEE;PARTSTAT=ACCEPTED:mailto:luffy@example.com
END:VEVENT
END:VCALENDAR
ICS)->create();
    $queriesToRender = function (string $sees) use ($user): int {
        DB::flushQueryLog();
        DB::enableQueryLog();

        Livewire::actingAs($user)->test('pages::kiosk.calendar')->set('format', 'day')->assertSee($sees);

        return count(DB::getQueryLog());
    };

    $addFeed(1);
    $oneFeed = $queriesToRender('Meeting 1');

    $addFeed(2);
    $addFeed(3);

    expect($queriesToRender('Meeting 3'))->toBe($oneFeed);
});
