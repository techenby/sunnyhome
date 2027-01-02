<?php

use App\Models\Recipe;
use Illuminate\Support\Facades\Cache;
use Native\Mobile\Events\App\AppBackgrounded;
use Native\Mobile\Events\App\AppForegrounded;
use Native\Mobile\Testing\Native;
use Native\Mobile\Testing\TestableComponent;
use NativePHP\LocalNotifications\Events\PermissionGranted;
use Techenby\Ring\Events\AlarmRepeated;
use Techenby\Ring\Events\AlarmStopped;
use Techenby\Ring\Events\PermissionChanged;
use Vos\LiveActivities\ActivityContent;
use Vos\LiveActivities\Capabilities;
use Vos\LiveActivities\Support\ActivityFixture;

beforeEach(function () {
    seedSunnyData();

    Recipe::find(1)->update([
        'servings' => '4 people',
        'ingredients' => [
            ['type' => 'heading', 'text' => 'Dry'],
            ['type' => 'item', 'text' => '2 cups all-purpose flour', 'quantity' => 2, 'quantity_max' => null, 'unit' => 'cup', 'name' => 'all-purpose flour'],
            ['type' => 'item', 'text' => '2 tbsp sugar', 'quantity' => 2, 'quantity_max' => null, 'unit' => 'tbsp', 'name' => 'sugar'],
            ['type' => 'heading', 'text' => 'Wet'],
            ['type' => 'item', 'text' => '2 large eggs', 'quantity' => 2, 'quantity_max' => null, 'unit' => null, 'name' => 'large eggs'],
            ['type' => 'item', 'text' => 'Butter, for the griddle', 'quantity' => null, 'quantity_max' => null, 'unit' => null, 'name' => 'Butter, for the griddle'],
        ],
        'instructions' => [
            ['type' => 'step', 'text' => 'Whisk the flour and sugar together.', 'timers' => []],
            ['type' => 'heading', 'text' => 'Batter'],
            ['type' => 'step', 'text' => 'Beat in the eggs, then rest the batter for 5 minutes.', 'timers' => [['seconds' => 300]]],
            ['type' => 'step', 'text' => 'Cook for 2–3 minutes, then flip and cook 1 minute more.', 'timers' => [['seconds' => 120], ['seconds' => 60]]],
            ['type' => 'step', 'text' => 'Chill overnight, about 12 hours.', 'timers' => [['seconds' => 43200]]],
        ],
    ]);
});

it('opens on the prep tab with the ingredients and no tab bar', function () {
    Native::visit('/recipes/1/cook')
        ->assertNavTitle('Cook mode')
        ->assertSee('Buttermilk Pancakes')
        ->assertSet('servings', 4)
        ->assertSee('0 of 4 ready')
        ->assertSee('DRY')
        ->assertSee('WET')
        ->assertSee('2 cups')
        ->assertSee('all-purpose flour')
        ->assertSee('Butter, for the griddle')
        ->assertSee('Start cooking')
        ->assertDontSee('Whisk the flour and sugar together.')
        ->assertMissingElement('pressable', fn (array $node): bool => ($node['ref'] ?? null) === 'cook-ingredient-0')
        ->assertTabBarHidden()
        ->assertAccessible();
});

it('offers cook mode from a recipe that has something to cook', function () {
    Native::visit('/recipes/1')
        ->assertElement('pressable', fn (array $node): bool => ($node['ref'] ?? null) === 'cook-recipe');

    Recipe::find(5)->update(['ingredients' => null, 'instructions' => null]);

    Native::visit('/recipes/5')
        ->assertMissingElement('pressable', fn (array $node): bool => ($node['ref'] ?? null) === 'cook-recipe');
});

it('scales the amounts with the servings', function () {
    Native::visit('/recipes/1/cook')
        ->tap('cook-more-servings')
        ->tap('cook-more-servings')
        ->assertSet('servings', 6)
        ->assertSee('3 cups')
        ->assertSee('3 Tbsp')
        ->assertSee('Butter, for the griddle')
        ->call('changeServings', -10)
        ->assertSet('servings', 1)
        ->assertSee('1/2 cup')
        ->assertSee('1/2 Tbsp');
});

it('hides the servings control when the recipe has no serving count', function () {
    Recipe::find(1)->update(['servings' => null]);

    Native::visit('/recipes/1/cook')
        ->assertSet('servings', null)
        ->assertMissingElement('row', fn (array $node): bool => ($node['ref'] ?? null) === 'cook-servings')
        ->assertSee('2 cups');
});

it('ticks ingredients off', function () {
    Native::visit('/recipes/1/cook')
        ->tap('cook-ingredient-1')
        ->tap('cook-ingredient-4')
        ->assertSet('checked', [1 => '2 cups all-purpose flour', 4 => '2 large eggs'])
        ->assertSee('2 of 4 ready')
        ->assertSee('2/4')
        ->tap('cook-ingredient-1')
        ->assertSet('checked', [4 => '2 large eggs'])
        ->call('toggleIngredient', 0)
        ->assertSet('checked', [4 => '2 large eggs']);
});

it('walks through the steps', function () {
    Native::visit('/recipes/1/cook')
        ->tap('cook-go-to-steps')
        ->assertSet('tab', 1)
        ->assertSee('Whisk the flour and sugar together.')
        ->assertSee('Batter')
        ->assertSee('Current step')
        ->assertSee('Next: step 2')
        ->assertMissingElement('pressable', fn (array $node): bool => ($node['ref'] ?? null) === 'cook-previous-step')
        ->tap('cook-next-step')
        ->assertSet('step', 2)
        ->assertSee('2/4')
        ->tap('cook-step-4-select')
        ->assertSet('step', 4)
        ->assertSee('Done cooking')
        ->tap('cook-previous-step')
        ->assertSet('step', 3)
        ->tap('cook-tab-prep')
        ->assertSee('Back to step 3');
});

function openedFromTheRecipe(TestableComponent $screen): TestableComponent
{
    $router = (fn () => $this->nativeRouter)->call($screen->instance());

    (function () {
        array_unshift($this->stack, ['component' => null, 'uri' => '/recipes/1', 'params' => ['id' => '1']]);
    })->call($router);

    return $screen;
}

it('goes back to the recipe after the last step', function () {
    openedFromTheRecipe(Native::visit('/recipes/1/cook'))
        ->call('goToStep', 4)
        ->tap('cook-next-step')
        ->assertWentBack();
});

it('goes back to the recipe from the back button', function () {
    openedFromTheRecipe(Native::visit('/recipes/1/cook'))
        ->pressBack()
        ->assertWentBack();
});

it('opens the recipe when cook mode was opened directly and there is nothing to go back to', function () {
    Native::visit('/recipes/1/cook')
        ->pressBack()
        ->assertReplacedWith('/recipes/1');

    Native::visit('/recipes/1/cook')
        ->call('goToStep', 4)
        ->tap('cook-next-step')
        ->assertReplacedWith('/recipes/1');
});

it('offers timers for a step’s durations, except very long ones', function () {
    Native::visit('/recipes/1/cook')
        ->call('showTab', 1)
        ->assertSee('5:00')
        ->assertSee('2:00')
        ->assertSee('then 1 min')
        ->assertElement('pressable', fn (array $node): bool => ($node['ref'] ?? null) === 'cook-step-2-timer')
        ->assertMissingElement('pressable', fn (array $node): bool => ($node['ref'] ?? null) === 'cook-step-1-timer')
        ->assertMissingElement('pressable', fn (array $node): bool => ($node['ref'] ?? null) === 'cook-step-4-timer');
});

it('counts a timer down, alerts when it ends and offers the next duration', function () {
    $this->freezeSecond();

    $screen = Native::visit('/recipes/1/cook')
        ->call('showTab', 1)
        ->tap('cook-step-3-timer')
        ->assertSet('timerStep', 3)
        ->assertSee('STEP 3 TIMER')
        ->assertSee('Stop timer')
        ->assertSee('left of 2:00');

    $this->travel(45)->seconds();

    $screen->firePoll('tick')
        ->assertSee('1:15')
        ->tap('cook-tab-prep')
        ->assertSee('STEP 3 TIMER');

    $this->travel(75)->seconds();

    $screen->firePoll('tick')
        ->assertSet('timerStep', null)
        ->assertToastShown(fn (array $params): bool => $params['message'] === 'Step 3 timer is done' && $params['variant'] === 'info')
        ->assertDontSee('STEP 3 TIMER')
        ->tap('cook-tab-cook')
        ->assertSee('1:00')
        ->assertDontSee('then 1 min');
});

it('stops a running timer from the dock', function () {
    Native::visit('/recipes/1/cook')
        ->call('toggleTimer', 2)
        ->assertSet('timerStep', 2)
        ->tap('cook-timer-stop')
        ->assertSet('timerStep', null)
        ->assertSet('timerEndsAt', null)
        ->assertDontSee('STEP 2 TIMER');
});

it('remembers progress and a running timer when the screen is opened again', function () {
    $this->freezeSecond();

    Native::visit('/recipes/1/cook')
        ->tap('cook-more-servings')
        ->tap('cook-ingredient-1')
        ->call('goToStep', 2)
        ->call('toggleTimer', 2);

    $this->travel(60)->seconds();

    Native::visit('/recipes/1/cook')
        ->assertSet('servings', 5)
        ->assertSet('checked', [1 => '2 cups all-purpose flour'])
        ->assertSet('step', 2)
        ->assertSet('tab', 1)
        ->assertSee('STEP 2 TIMER')
        ->assertSee('4:00');
});

it('shows a missing recipe', function () {
    Native::visit('/recipes/999/cook')
        ->assertElement('column', fn (array $node): bool => ($node['ref'] ?? null) === 'cook-recipe-missing');
});

it('keeps the screen awake while cooking and lets it sleep again afterwards', function () {
    $requests = [];
    Native::fakeBridge()->respondTo('MobileScreen.KeepAwake', function (array $params) use (&$requests): array {
        $requests[] = $params['enabled'];

        return ['enabled' => $params['enabled']];
    });

    $screen = Native::visit('/recipes/1/cook')
        ->assertSet('staysAwake', true)
        ->assertSee('Screen stays on');

    $screen->instance()->unmount();

    expect($requests)->toBe([true, false]);
});

it('says nothing about the screen when it cannot be kept awake', function () {
    Native::visit('/recipes/1/cook')
        ->assertSet('staysAwake', false)
        ->assertDontSee('Screen stays on');
});

it('does not keep the screen awake for a missing recipe', function () {
    Native::fakeBridge()->respondTo('MobileScreen.KeepAwake', fn (array $params): array => ['enabled' => $params['enabled']]);

    Native::visit('/recipes/999/cook')->assertSet('staysAwake', false);
});

it('returns to the top when switching tabs and brings the current step into view', function () {
    $scrollsTo = fn (int $child) => fn (array $node): bool => ($node['ref'] ?? null) === 'cook-recipe'
        && ($node['props']['auto_scroll_to'] ?? null) === $child;

    Native::visit('/recipes/1/cook')
        ->assertElement('scroll_view', $scrollsTo(0))
        ->tap('cook-tab-cook')
        ->assertElement('scroll_view', $scrollsTo(1))
        ->tap('cook-tab-prep')
        ->assertElement('scroll_view', $scrollsTo(0))
        ->call('goToStep', 3)
        ->assertElement('scroll_view', $scrollsTo(5))
        ->tap('cook-next-step')
        ->assertElement('scroll_view', $scrollsTo(6));
});

it('schedules a notification for when a timer ends', function () {
    $this->freezeSecond();

    Native::visit('/recipes/1/cook')->call('toggleTimer', 2)->assertSet('timerAlert', 'notification');

    expect(alertCalls())->toBe([
        'Ring.Schedule cook-timer-1-step-2',
        'Ring.Cancel cook-timer-1-step-2',
        'LocalNotification.RequestPermission',
        'LocalNotification.Schedule cook-timer-1-step-2',
    ]);

    Native::fakeBridge()->assertScheduled(fn (array $notification): bool => $notification['id'] === 'cook-timer-1-step-2'
        && $notification['title'] === 'Step 2 timer is done'
        && $notification['body'] === 'Buttermilk Pancakes'
        && $notification['url'] === '/recipes/1/cook'
        && $notification['scheduledAt'] === now()->addSeconds(300)->timestamp);
});

it('never schedules the notification before the timer ends, partway through a second', function () {
    $this->travelTo(now()->startOfSecond()->addMilliseconds(600));

    $screen = Native::visit('/recipes/1/cook')->call('toggleTimer', 2);

    Native::fakeBridge()->assertScheduled(fn (array $notification): bool => $notification['scheduledAt'] === $screen->get('timerEndsAt'));
});

it('rings an alarm instead of a notification where the phone can ring one', function () {
    $this->freezeSecond();

    $bridge = Native::fakeBridge()->allowAlarms();

    Native::visit('/recipes/1/cook')->call('toggleTimer', 2)->assertSet('timerAlert', 'alarm');

    expect(alertCalls())->toBe(['Ring.Schedule cook-timer-1-step-2', 'LocalNotification.Cancel cook-timer-1-step-2']);

    $bridge->assertAlarmScheduled(fn (array $alarm): bool => $alarm['id'] === 'cook-timer-1-step-2'
        && $alarm['firesAt'] === now()->addSeconds(300)->timestamp
        && $alarm['title'] === 'Step 2 timer · Buttermilk Pancakes'
        && $alarm['repeatLabel'] === '+1 min'
        && $alarm['repeatSeconds'] === 60
        && $alarm['url'] === '/recipes/1/cook')
        ->assertNotCalled('LocalNotification.RequestPermission')
        ->assertNothingSent();
});

it('leaves the alert to a ringing alarm when a timer ends', function () {
    $screen = endedTimer(alarmStatus());

    Native::fakeBridge()->withScheduledAlarms([scheduledAlarm('cook-timer-1-step-2', ringing: true)]);

    $screen->firePoll('tick')->assertSet('timerStep', null)->assertSet('endedTimers', []);

    expect(alertCalls())->toBe([]);
    assertNoInAppAlert();
});

it('waits a moment for an alarm that is about to ring', function () {
    $screen = endedTimer(alarmStatus());

    Native::fakeBridge()->withScheduledAlarms([scheduledAlarm('cook-timer-1-step-2')]);

    $screen->firePoll('tick')->assertSet('endedTimers', [2 => ['endsAt' => now()->timestamp, 'alert' => 'alarm']]);

    $this->travel(1)->seconds();
    Native::fakeBridge()->withScheduledAlarms([scheduledAlarm('cook-timer-1-step-2', ringing: true)]);

    $screen->firePoll('tick')->assertSet('endedTimers', []);

    expect(alertCalls())->toBe([]);
    assertNoInAppAlert();
});

it('says nothing more when the alarm is stopped straight away', function () {
    $screen = endedTimer(alarmStatus());

    Native::fakeBridge()->withScheduledAlarms([]);

    $screen->firePoll('tick')
        ->emitNative(AlarmStopped::class, ['id' => 'cook-timer-1-step-2', 'url' => '/recipes/1/cook']);

    $this->travel(6)->seconds();

    $screen->firePoll('tick')->assertSet('endedTimers', [])->assertSet('alarmsHeard', []);

    expect(alertCalls())->toBe([]);
    assertNoInAppAlert();
});

it('alerts in the app when the alarm was removed before it rang', function () {
    $screen = endedTimer(alarmStatus());

    Native::fakeBridge()->withScheduledAlarms([]);

    $screen->firePoll('tick')->assertSet('endedTimers', [2 => ['endsAt' => now()->timestamp, 'alert' => 'alarm']]);
    assertNoInAppAlert();

    $this->travel(6)->seconds();

    $screen->firePoll('tick')->assertSet('endedTimers', [])->assertToastShown(fn (array $params): bool => $params['message'] === 'Step 2 timer is done');

    Native::fakeBridge()->assertCalled('Device.Vibrate');
});

it('alerts in the app when an alarm should have rung by now and hasn’t', function () {
    $screen = endedTimer(alarmStatus());

    $this->travel(10)->seconds();
    Native::fakeBridge()->withScheduledAlarms([scheduledAlarm('cook-timer-1-step-2', firesAt: now()->timestamp - 10)]);

    $screen->firePoll('tick')->assertToastShown(fn (array $params): bool => $params['message'] === 'Step 2 timer is done');

    expect(alertCalls())->toBe(['Ring.Cancel cook-timer-1-step-2']);
});

it('leaves a snoozed alarm alone and says nothing more', function () {
    $screen = endedTimer(alarmStatus());

    $this->travel(20)->seconds();
    Native::fakeBridge()->withScheduledAlarms([scheduledAlarm('cook-timer-1-step-2', firesAt: now()->timestamp + 40)]);

    $screen->firePoll('tick')->assertSet('endedTimers', []);

    expect(alertCalls())->toBe([]);
    assertNoInAppAlert();
});

it('takes the phone’s word that an alarm was snoozed', function () {
    $screen = endedTimer(alarmStatus());

    Native::fakeBridge()->withScheduledAlarms([]);

    $screen->emitNative(AlarmRepeated::class, ['id' => 'cook-timer-1-step-2', 'firesAt' => now()->timestamp + 60])
        ->firePoll('tick')
        ->assertSet('endedTimers', []);

    expect(alertCalls())->toBe([]);
    assertNoInAppAlert();
});

it('leaves a snoozed alarm for one step ringing when another step’s timer starts', function () {
    $screen = endedTimer(alarmStatus());

    $this->travel(20)->seconds();
    Native::fakeBridge()->withScheduledAlarms([scheduledAlarm('cook-timer-1-step-2', firesAt: now()->timestamp + 40)]);

    $screen->firePoll('tick')->tap('cook-step-3-timer')->assertSet('timerStep', 3);

    expect(alertCalls())->toBe(['Ring.Schedule cook-timer-1-step-3', 'LocalNotification.Cancel cook-timer-1-step-3']);
});

it('leaves an ended timer’s alarm alone when another step’s timer starts before cook mode has looked at it', function () {
    $screen = endedTimer(alarmStatus());

    $this->travel(30)->seconds();

    $screen->call('toggleTimer', 3)
        ->assertSet('timerStep', 3)
        ->assertSet('endedTimers', [2 => ['endsAt' => now()->timestamp - 30, 'alert' => 'alarm']]);

    expect(alertCalls())->toBe(['Ring.Schedule cook-timer-1-step-3', 'LocalNotification.Cancel cook-timer-1-step-3']);
});

it('cancels the running timer’s alarm when another step’s timer starts', function () {
    Native::fakeBridge()->allowAlarms();

    Native::visit('/recipes/1/cook')->call('toggleTimer', 2)->call('toggleTimer', 3)->assertSet('timerStep', 3);

    expect(alertCalls())->toBe([
        'Ring.Schedule cook-timer-1-step-2',
        'LocalNotification.Cancel cook-timer-1-step-2',
        'Ring.Cancel cook-timer-1-step-2',
        'LocalNotification.Cancel cook-timer-1-step-2',
        'Ring.Schedule cook-timer-1-step-3',
        'LocalNotification.Cancel cook-timer-1-step-3',
    ]);
});

it('cancels the alarm when a timer is stopped', function () {
    Native::fakeBridge()->allowAlarms();

    $screen = Native::visit('/recipes/1/cook')->call('toggleTimer', 2);
    Native::fakeBridge()->calls = [];

    $screen->tap('cook-timer-stop');

    expect(alertCalls())->toBe(['Ring.Cancel cook-timer-1-step-2', 'LocalNotification.Cancel cook-timer-1-step-2']);
});

it('shows a running timer as a live activity where the phone supports it', function () {
    $this->freezeSecond();
    config(['nativephp.deeplink_scheme' => 'sunnyhome']);

    $bridge = Native::fakeBridge()
        ->withLiveActivitiesCapabilities(Capabilities::fromArray(['platform' => 'ios', 'supported' => true, 'enabled' => true, 'push' => false, 'promoted' => false]))
        ->withLiveActivityStarted(ActivityFixture::make('cook-timer-1', ActivityContent::make('Buttermilk Pancakes'), deepLink: 'sunnyhome://recipes/1/cook'));

    Native::visit('/recipes/1/cook')->call('toggleTimer', 2);

    $bridge
        ->assertLiveActivityStarted('cook-timer-1', fn (ActivityContent $content): bool => $content->toArray()['title'] === 'Buttermilk Pancakes'
            && $content->toArray()['subtitle'] === 'Step 2 timer')
        ->assertLiveActivityLinked('cook-timer-1', 'sunnyhome://recipes/1/cook');
});

it('starts no live activity where the phone does not support one', function () {
    Native::visit('/recipes/1/cook')->call('toggleTimer', 2)->assertSet('timerStep', 2);

    Native::fakeBridge()->assertNotCalled('LiveActivities.Start');
});

it('starts no live activity when live activities are switched off for the build', function () {
    config(['services.sunny.live_activities' => false]);

    $bridge = Native::fakeBridge()
        ->withLiveActivitiesCapabilities(Capabilities::fromArray(['platform' => 'ios', 'supported' => true, 'enabled' => true, 'push' => false, 'promoted' => false]));

    Native::visit('/recipes/1/cook')->call('toggleTimer', 2)->assertSet('timerStep', 2);

    $bridge->assertScheduled(fn (array $notification): bool => $notification['id'] === 'cook-timer-1-step-2')
        ->assertNotCalled('LiveActivities.Capabilities')
        ->assertNotCalled('LiveActivities.Start');
});

it('cancels the notification and ends the live activity when a timer is stopped', function () {
    $bridge = Native::fakeBridge()
        ->withLiveActivities(ActivityFixture::make('cook-timer-1', ActivityContent::make('Buttermilk Pancakes'), id: 'activity-1'))
        ->withLiveActivityEnded('activity-1');

    Native::visit('/recipes/1/cook')
        ->call('toggleTimer', 2)
        ->tap('cook-timer-stop');

    $bridge->assertCancelled('cook-timer-1-step-2')->assertLiveActivityEnded('activity-1');
});

it('leaves the alert to the notification once notifications are allowed', function () {
    $this->freezeSecond();

    $screen = Native::visit('/recipes/1/cook')
        ->call('showTab', 1)
        ->emitNative(PermissionGranted::class, ['granted' => true])
        ->assertSet('notifies', true)
        ->tap('cook-step-2-timer');

    $this->travel(300)->seconds();
    Native::fakeBridge()->calls = [];

    $screen->firePoll('tick')->assertSet('timerStep', null)->assertSet('endedTimers', []);

    expect(alertCalls())->toBe([]);
    assertNoInAppAlert();
});

it('alerts in the app and cancels the late alarm where Android only allows inexact alarms', function () {
    $screen = endedTimer(alarmStatus(exact: false), platform: 'android', notifies: true);

    $screen->assertSet('timerAlert', 'late-alarm');
    Native::fakeBridge()->withScheduledAlarms([scheduledAlarm('cook-timer-1-step-2')]);

    $screen->firePoll('tick')
        ->assertSet('endedTimers', [])
        ->assertToastShown(fn (array $params): bool => $params['message'] === 'Step 2 timer is done');

    expect(alertCalls())->toBe(['Ring.Cancel cook-timer-1-step-2']);
    Native::fakeBridge()->assertCalled('Device.Vibrate');
});

it('leaves a late alarm to ring while the app is in the background', function () {
    $this->freezeSecond();

    Native::fakeBridge()->respondTo('Ring.Status', alarmStatus(exact: false))->respondTo('Ring.Schedule', ['scheduled' => true, 'exact' => false]);

    $screen = Native::visit('/recipes/1/cook', platform: 'android')->call('showTab', 1)->tap('cook-step-2-timer')->emitNative(AppBackgrounded::class);

    $this->travel(300)->seconds();
    Native::fakeBridge()->calls = [];
    Native::fakeBridge()->withScheduledAlarms([scheduledAlarm('cook-timer-1-step-2', firesAt: now()->timestamp)]);

    $screen->firePoll('tick')->assertSet('endedTimers', [2 => ['endsAt' => now()->timestamp, 'alert' => 'late-alarm']]);

    $this->travel(120)->seconds();
    Native::fakeBridge()->withScheduledAlarms([scheduledAlarm('cook-timer-1-step-2', firesAt: now()->timestamp - 120, ringing: true)]);

    $screen->firePoll('tick')->emitNative(AppForegrounded::class, ['secondsAway' => 420])->firePoll('tick')->assertSet('endedTimers', []);

    expect(alertCalls())->toBe([]);
    assertNoInAppAlert();
});

it('asks iOS about alarms without waiting and sends a notification for the first timer', function () {
    $this->freezeSecond();

    Native::fakeBridge()->respondTo('Ring.Status', alarmStatus('notDetermined'));

    Native::visit('/recipes/1/cook', platform: 'ios')->call('toggleTimer', 2)->assertSet('timerAlert', 'notification');

    expect(alertCalls())->toBe(['Ring.RequestPermission', 'LocalNotification.Schedule cook-timer-1-step-2']);
});

it('rings the running timer as an alarm once iOS alarms are allowed, before removing the notification', function () {
    $this->freezeSecond();

    $bridge = Native::fakeBridge()->respondTo('Ring.Status', alarmStatus('notDetermined'));

    $screen = Native::visit('/recipes/1/cook', platform: 'ios')->call('toggleTimer', 2);

    $this->travel(20)->seconds();
    $bridge->allowAlarms();
    $bridge->calls = [];

    $screen->emitNative(PermissionChanged::class, ['authorization' => 'authorized'])
        ->assertSet('timerStep', 2)
        ->assertSet('timerAlert', 'alarm');

    expect(alertCalls())->toBe(['Ring.Schedule cook-timer-1-step-2', 'LocalNotification.Cancel cook-timer-1-step-2']);
    $bridge->assertAlarmScheduled(fn (array $alarm): bool => $alarm['firesAt'] === now()->addSeconds(280)->timestamp);
});

it('asks for notifications once iOS alarms are denied', function () {
    $bridge = Native::fakeBridge()->respondTo('Ring.Status', alarmStatus('notDetermined'));

    $screen = Native::visit('/recipes/1/cook', platform: 'ios')->call('toggleTimer', 2);

    $bridge->allowAlarms(false);
    $bridge->calls = [];

    $screen->emitNative(PermissionChanged::class, ['authorization' => 'denied'])->assertSet('timerAlert', 'notification');

    expect(alertCalls())->toBe([
        'Ring.Schedule cook-timer-1-step-2',
        'Ring.Cancel cook-timer-1-step-2',
        'LocalNotification.RequestPermission',
        'LocalNotification.Schedule cook-timer-1-step-2',
    ]);
});

it('sets up the alarm when cook mode opens again after the app closed before iOS had an answer', function () {
    $this->freezeSecond();

    $bridge = Native::fakeBridge()->respondTo('Ring.Status', alarmStatus('notDetermined'));

    Native::visit('/recipes/1/cook', platform: 'ios')->call('toggleTimer', 2);

    $this->travel(30)->seconds();
    $bridge->allowAlarms();
    $bridge->calls = [];

    Native::visit('/recipes/1/cook', platform: 'ios')->assertSet('timerStep', 2)->assertSet('timerAlert', 'alarm');

    expect(alertCalls())->toBe(['Ring.Schedule cook-timer-1-step-2', 'LocalNotification.Cancel cook-timer-1-step-2']);
    $bridge->assertAlarmScheduled(fn (array $alarm): bool => $alarm['firesAt'] === now()->addSeconds(270)->timestamp);
});

it('schedules Android alarms straight away, since asking there never holds up the screen', function () {
    Native::fakeBridge()->respondTo('Ring.Status', alarmStatus('notDetermined'))->respondTo('Ring.Schedule', ['scheduled' => true]);

    Native::visit('/recipes/1/cook', platform: 'android')->call('toggleTimer', 2);

    expect(alertCalls())->toBe(['Ring.Schedule cook-timer-1-step-2', 'LocalNotification.Cancel cook-timer-1-step-2']);
});

it('sets the alarm up again when cook mode opens after the app was closed', function () {
    $this->freezeSecond();

    $bridge = Native::fakeBridge()->allowAlarms();

    Native::visit('/recipes/1/cook', platform: 'android')->call('toggleTimer', 2);

    $this->travel(60)->seconds();
    $bridge->calls = [];

    Native::visit('/recipes/1/cook', platform: 'android')->assertSet('timerStep', 2);

    expect(alertCalls())->toBe(['Ring.Schedule cook-timer-1-step-2', 'LocalNotification.Cancel cook-timer-1-step-2']);
    $bridge->assertAlarmScheduled(fn (array $alarm): bool => $alarm['firesAt'] === now()->addSeconds(240)->timestamp);
});

it('sets the alarm up again when the app comes back from the background', function () {
    $this->freezeSecond();

    $bridge = Native::fakeBridge()->allowAlarms();

    $screen = Native::visit('/recipes/1/cook')->call('toggleTimer', 2)->emitNative(AppBackgrounded::class);

    $this->travel(60)->seconds();
    $bridge->respondTo('Ring.Status', alarmStatus('denied'))->respondTo('Ring.Schedule', ['scheduled' => false]);
    $bridge->calls = [];

    $screen->emitNative(AppForegrounded::class, ['secondsAway' => 60])->assertSet('timerAlert', 'notification');

    expect(alertCalls())->toBe([
        'Ring.Schedule cook-timer-1-step-2',
        'Ring.Cancel cook-timer-1-step-2',
        'LocalNotification.RequestPermission',
        'LocalNotification.Schedule cook-timer-1-step-2',
    ]);
});

it('alerts in the app when a timer ended while its alarm was lost', function () {
    $this->freezeSecond();

    $bridge = Native::fakeBridge()->allowAlarms();

    Native::visit('/recipes/1/cook', platform: 'android')->call('toggleTimer', 2);

    $this->travel(360)->seconds();
    $bridge->withScheduledAlarms([scheduledAlarm('cook-timer-1-step-2', firesAt: now()->timestamp - 60)]);
    $bridge->calls = [];

    Native::visit('/recipes/1/cook', platform: 'android')
        ->firePoll('tick')
        ->assertSet('endedTimers', [])
        ->assertToastShown(fn (array $params): bool => $params['message'] === 'Step 2 timer is done');

    expect(alertCalls())->toBe(['Ring.Cancel cook-timer-1-step-2']);
    $bridge->assertCalled('Device.Vibrate');
});

it('alerts in the app when alarms were switched off while a timer ran', function () {
    $screen = endedTimer(alarmStatus());

    Native::fakeBridge()->respondTo('Ring.Status', alarmStatus('denied'))->withScheduledAlarms([]);

    $screen->firePoll('tick')->assertToastShown(fn (array $params): bool => $params['message'] === 'Step 2 timer is done');

    Native::fakeBridge()->assertCalled('Device.Vibrate');
});

it('says the timer is done without buzzing when the cook comes back and can’t be told whether the alarm rang', function () {
    $this->freezeSecond();

    $bridge = Native::fakeBridge()->allowAlarms()->withScheduledAlarms([]);

    Native::visit('/recipes/1/cook')->call('toggleTimer', 2);

    $this->travel(360)->seconds();

    $screen = Native::visit('/recipes/1/cook')->firePoll('tick')->assertSet('endedTimers', [2 => ['endsAt' => now()->timestamp - 60, 'alert' => 'alarm']]);

    $this->travel(5)->seconds();

    $screen->firePoll('tick')->assertSet('endedTimers', [])->assertToastShown(fn (array $params): bool => $params['message'] === 'Step 2 timer is done');
    $bridge->assertNotCalled('Device.Vibrate');
});

it('says nothing more when word of the stopped alarm arrives after the cook comes back', function () {
    $this->freezeSecond();

    Native::fakeBridge()->allowAlarms()->withScheduledAlarms([]);

    $screen = Native::visit('/recipes/1/cook')->call('toggleTimer', 2)->emitNative(AppBackgrounded::class);

    $this->travel(360)->seconds();

    $screen->firePoll('tick')
        ->emitNative(AppForegrounded::class, ['secondsAway' => 360])
        ->firePoll('tick')
        ->emitNative(AlarmStopped::class, ['id' => 'cook-timer-1-step-2', 'url' => '/recipes/1/cook']);

    $this->travel(5)->seconds();

    $screen->firePoll('tick')->assertSet('endedTimers', []);
    assertNoInAppAlert();
});

it('moves a timer started before each step had its own alarm onto the step’s alarm', function () {
    $this->freezeSecond();
    Cache::put('cook-recipe.1', ['tab' => 1, 'step' => 2, 'timerStep' => 2, 'timerEndsAt' => now()->timestamp + 200, 'timerSeconds' => 300, 'timerRings' => true, 'timerPositions' => [], 'notifies' => false]);

    $bridge = Native::fakeBridge()->allowAlarms();

    $screen = Native::visit('/recipes/1/cook')->assertSet('timerStep', 2)->assertSet('timerAlert', 'alarm');

    expect(alertCalls())->toBe([
        'Ring.Cancel cook-timer-1',
        'LocalNotification.Cancel cook-timer-1',
        'Ring.Schedule cook-timer-1-step-2',
        'LocalNotification.Cancel cook-timer-1-step-2',
    ]);
    $bridge->assertAlarmScheduled(fn (array $alarm): bool => $alarm['firesAt'] === now()->addSeconds(200)->timestamp);

    $bridge->calls = [];
    $screen->tap('cook-timer-stop');

    expect(alertCalls())->toBe(['Ring.Cancel cook-timer-1-step-2', 'LocalNotification.Cancel cook-timer-1-step-2']);
});

it('leaves the alarm of an ended timer from before each step had its own alone', function () {
    $this->freezeSecond();
    Cache::put('cook-recipe.1', ['timerStep' => 2, 'timerEndsAt' => now()->timestamp - 30, 'timerSeconds' => 300, 'timerRings' => true]);

    Native::fakeBridge()->allowAlarms();

    Native::visit('/recipes/1/cook')->firePoll('tick')->assertSet('endedTimers', [2 => ['endsAt' => now()->timestamp - 30, 'alert' => 'alarm']]);

    expect(alertCalls())->toBe([]);
});

it('stays on cook mode when the alarm it set opens it again', function (string $uri) {
    Native::visit('/recipes/1/cook')
        ->emitNative('__deeplink', ['uri' => $uri])
        ->assertNoNavigation();
})->with(['/recipes/1/cook', '/recipes/1/cook/', '/recipes/1/cook?from=alarm']);

it('still follows links to other screens from cook mode', function () {
    Native::visit('/recipes/1/cook')
        ->emitNative('__deeplink', ['uri' => '/recipes/2/cook'])
        ->assertNavigatedTo('/recipes/2/cook');
});

/**
 * Cook mode with step 2's five-minute timer just ended and its alarm set up
 * as the status says, before the first tick looks at it. Calls made to set
 * it up are cleared.
 *
 * @param  array<string, mixed>  $status
 */
function endedTimer(array $status, string $platform = 'ios', bool $notifies = false): TestableComponent
{
    test()->freezeSecond();

    Native::fakeBridge()->respondTo('Ring.Status', $status)->respondTo('Ring.Schedule', ['scheduled' => $status['authorization'] === 'authorized', 'exact' => $status['exact']]);

    $screen = Native::visit('/recipes/1/cook', platform: $platform)->call('showTab', 1);

    if ($notifies) {
        $screen->emitNative(PermissionGranted::class, ['granted' => true]);
    }

    $screen->tap('cook-step-2-timer');

    test()->travel(300)->seconds();

    Native::fakeBridge()->calls = [];

    return $screen;
}

/**
 * The alarm and notification calls cook mode made, in order.
 *
 * @return list<string>
 */
function alertCalls(): array
{
    $methods = ['Ring.Schedule', 'Ring.Cancel', 'Ring.RequestPermission', 'LocalNotification.Schedule', 'LocalNotification.Cancel', 'LocalNotification.RequestPermission'];

    return collect(Native::fakeBridge()->calls)
        ->filter(fn (array $call): bool => in_array($call['method'], $methods, true))
        ->map(fn (array $call): string => trim($call['method'].' '.($call['params']['id'] ?? '')))
        ->values()
        ->all();
}

/**
 * @return array{supported: bool, authorization: string, exact: bool, fullScreen: bool}
 */
function alarmStatus(string $authorization = 'authorized', bool $exact = true): array
{
    return ['supported' => true, 'authorization' => $authorization, 'exact' => $exact, 'fullScreen' => true];
}

/**
 * @return array{id: string, title: string, firesAt: int, ringing: bool, url: string}
 */
function scheduledAlarm(string $id, ?int $firesAt = null, bool $ringing = false): array
{
    return ['id' => $id, 'title' => 'Step 2 timer · Buttermilk Pancakes', 'firesAt' => $firesAt ?? now()->timestamp, 'ringing' => $ringing, 'url' => '/recipes/1/cook'];
}

function assertNoInAppAlert(): void
{
    Native::fakeBridge()->assertNotCalled('ToastKit.Show')->assertNotCalled('Device.Vibrate');
}
