<?php

namespace App\NativeComponents;

use App\Enums\CookTimerAlert;
use App\Enums\CookTimerEnding;
use App\Support\Amount;
use App\Support\CookTimerAlerts;
use App\Support\Toast;
use Carbon\CarbonImmutable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Native\Mobile\Attributes\Computed;
use Native\Mobile\Attributes\On;
use Native\Mobile\Attributes\Poll;
use Native\Mobile\Events\App\AppBackgrounded;
use Native\Mobile\Events\App\AppForegrounded;
use Native\Mobile\Facades\Haptics;
use NativePHP\LocalNotifications\Events\PermissionGranted;
use SRWieZ\NativePHP\Mobile\Screen\Facades\Screen;
use Techenby\Ring\Events\AlarmRepeated;
use Techenby\Ring\Events\AlarmStopped;
use Techenby\Ring\Events\PermissionChanged;

class CookRecipe extends Component
{
    protected bool $hidesTabBar = true;

    public const TAB_PREP = 0;

    public const TAB_COOK = 1;

    private const LONGEST_TIMER = 4 * 60 * 60;

    /** What cook mode keeps while it is closed. */
    private const REMEMBERED = [
        'tab', 'servings', 'checked', 'step',
        'timerStep', 'timerEndsAt', 'timerSeconds', 'timerAlert', 'timerPositions',
        'endedTimers', 'alarmsHeard', 'notifies',
    ];

    public int $tab = self::TAB_PREP;

    public ?int $servings = null;

    /** @var array<int, string> */
    public array $checked = [];

    public int $step = 1;

    public ?int $timerStep = null;

    public ?int $timerEndsAt = null;

    public int $timerSeconds = 0;

    /** What tells the cook the running timer is done, a CookTimerAlert value. */
    public ?string $timerAlert = null;

    /**
     * Timers that have ended, by step, until cook mode knows whether anything
     * told the cook. That waits while the app is in the background.
     *
     * @var array<int, array{endsAt: int, alert: string}>
     */
    public array $endedTimers = [];

    /**
     * The alarms the phone said were stopped or snoozed.
     *
     * @var list<string>
     */
    public array $alarmsHeard = [];

    /** @var array<int, int> */
    public array $timerPositions = [];

    public bool $staysAwake = false;

    public bool $notifies = false;

    protected bool $inBackground = false;

    /** When cook mode was last opened or brought back to the foreground. */
    protected int $awakeSince = 0;

    public function mount(): void
    {
        $remembered = Cache::get($this->cacheKey(), []);

        foreach (Arr::only($remembered, self::REMEMBERED) as $property => $value) {
            $this->{$property} = $value;
        }

        $this->servings ??= $this->baseServings;
        $this->step = max(1, min(max(1, $this->stepCount), $this->step));
        $this->staysAwake = $this->recipe !== null && Screen::keepAwake();
        $this->awakeSince = now()->timestamp;

        $this->restoreTimer($remembered);
    }

    public function onResume(): void
    {
        $this->staysAwake = $this->recipe !== null && Screen::keepAwake();
    }

    public function unmount(): void
    {
        Screen::allowSleep();

        parent::unmount();
    }

    public function onBackPressed(): void
    {
        $this->leave();
    }

    /** @return array<string, mixed>|null */
    #[Computed]
    public function recipe(): ?array
    {
        return Recipes::find((int) $this->param('id'));
    }

    #[Computed]
    public function baseServings(): ?int
    {
        $count = preg_match('/\d+/', (string) ($this->recipe['servings'] ?? ''), $matches) === 1 ? (int) $matches[0] : 0;

        return $count > 0 ? $count : null;
    }

    /** @return list<array<string, mixed>> */
    #[Computed]
    public function ingredients(): array
    {
        $factor = $this->baseServings !== null && $this->servings !== null ? $this->servings / $this->baseServings : 1.0;
        $rows = [];

        foreach ($this->recipe['ingredients'] ?? [] as $index => $row) {
            $rows[] = $this->isHeading($row)
                ? [...$row, 'index' => $index]
                : [...$row, 'index' => $index, 'checked' => $this->isChecked($index), 'display' => Amount::scale($row, $factor)];
        }

        return $rows;
    }

    /** @return list<array<string, mixed>> */
    #[Computed]
    public function steps(): array
    {
        $number = 0;
        $rows = [];

        foreach ($this->recipe['instructions'] ?? [] as $row) {
            if ($this->isHeading($row)) {
                $rows[] = [...$row, 'number' => null];

                continue;
            }

            $number++;
            $durations = $this->durations($row);
            $position = $durations === [] ? 0 : ($this->timerPositions[$number] ?? 0) % count($durations);

            $rows[] = [
                ...$row,
                'number' => $number,
                'durations' => $durations,
                'next' => $durations[$position] ?? null,
                'upcoming' => array_slice($durations, $position + 1),
            ];
        }

        return $rows;
    }

    #[Computed]
    public function ingredientCount(): int
    {
        return collect($this->recipe['ingredients'] ?? [])->reject(fn (array $row): bool => $this->isHeading($row))->count();
    }

    #[Computed]
    public function checkedCount(): int
    {
        return collect($this->recipe['ingredients'] ?? [])->keys()->filter(fn (int $index): bool => $this->isChecked($index))->count();
    }

    #[Computed]
    public function stepCount(): int
    {
        return collect($this->recipe['instructions'] ?? [])->reject(fn (array $row): bool => $this->isHeading($row))->count();
    }

    /**
     * The child of the scroll view to bring into view. The view only moves
     * when this changes, so each tab asks for a different child: the top
     * marker on Prep, the header on step 1, and the step's own card after that.
     */
    #[Computed]
    public function scrollTarget(): int
    {
        if ($this->tab === self::TAB_PREP) {
            return 0;
        }

        if ($this->step <= 1) {
            return 1;
        }

        $position = collect($this->steps)->search(fn (array $row): bool => $row['number'] === $this->step);

        return $position === false ? 1 : $position + 2;
    }

    /** @return array{step: int, text: string, remaining: int, total: int, progress: float}|null */
    #[Computed]
    public function timer(): ?array
    {
        if ($this->timerStep === null || $this->timerEndsAt === null) {
            return null;
        }

        $remaining = max(0, $this->timerEndsAt - now()->timestamp);
        $step = collect($this->steps)->firstWhere('number', $this->timerStep);

        return [
            'step' => $this->timerStep,
            'text' => (string) ($step['text'] ?? ''),
            'remaining' => $remaining,
            'total' => $this->timerSeconds,
            'progress' => $this->timerSeconds > 0 ? 1 - $remaining / $this->timerSeconds : 1.0,
        ];
    }

    public function showTab(int $tab): void
    {
        $this->tab = $tab === self::TAB_COOK ? self::TAB_COOK : self::TAB_PREP;
        $this->remember();
    }

    public function changeServings(int $by): void
    {
        if ($this->servings !== null) {
            $this->servings = max(1, min(999, $this->servings + $by));
            $this->remember();
        }
    }

    public function toggleIngredient(int $index): void
    {
        $row = $this->recipe['ingredients'][$index] ?? null;

        if ($row === null || $this->isHeading($row)) {
            return;
        }

        if ($this->isChecked($index)) {
            unset($this->checked[$index]);
        } else {
            $this->checked[$index] = $row['text'];
        }

        $this->remember();
    }

    public function goToStep(int $step): void
    {
        $this->step = max(1, min(max(1, $this->stepCount), $step));
        $this->tab = self::TAB_COOK;
        $this->remember();
    }

    public function nextStep(): void
    {
        if ($this->step >= $this->stepCount) {
            $this->leave();

            return;
        }

        $this->goToStep($this->step + 1);
    }

    public function previousStep(): void
    {
        $this->goToStep($this->step - 1);
    }

    public function toggleTimer(int $step): void
    {
        $this->endTimerIfDue();

        if ($this->timerStep === $step) {
            $this->stopTimer();

            return;
        }

        $seconds = collect($this->steps)->firstWhere('number', $step)['next'] ?? null;

        if ($seconds === null) {
            return;
        }

        $alerts = app(CookTimerAlerts::class);

        if ($this->timerStep !== null) {
            $alerts->cancel($this->recipeId(), $this->timerStep);
        }

        unset($this->endedTimers[$step]);
        $this->forgetHeard($alerts->alarmId($this->recipeId(), $step));

        $this->timerStep = $step;
        $this->timerSeconds = $seconds;
        $this->timerEndsAt = now()->timestamp + $seconds;
        $this->timerAlert = $alerts->start($this->recipeId(), $this->recipeName(), $step, CarbonImmutable::createFromTimestamp($this->timerEndsAt))->value;
        $this->remember();
    }

    public function stopTimer(): void
    {
        $step = $this->timerStep;

        $this->clearTimer();
        $this->remember();

        if ($step !== null) {
            app(CookTimerAlerts::class)->clear($this->recipeId(), $step);
        }
    }

    /**
     * The answer to the alarm permission prompt the first timer raised. The
     * timer went ahead with a notification, so set up its alarm now, or fall
     * back to asking for notifications.
     */
    #[On(PermissionChanged::class)]
    public function alarmsAnswered(): void
    {
        $this->rescheduleTimer();
    }

    #[On(AlarmStopped::class)]
    public function alarmStopped(string $id): void
    {
        $this->hear($id);
    }

    #[On(AlarmRepeated::class)]
    public function alarmRepeated(string $id): void
    {
        $this->hear($id);
    }

    #[On(AppBackgrounded::class)]
    public function backgrounded(): void
    {
        $this->inBackground = true;
    }

    /**
     * Alarm permission may have changed in Settings while the app was away,
     * so the running timer is set up again.
     */
    #[On(AppForegrounded::class)]
    public function foregrounded(): void
    {
        $this->inBackground = false;
        $this->awakeSince = now()->timestamp;

        $this->rescheduleTimer();
    }

    #[On(PermissionGranted::class)]
    public function notificationsAllowed(bool $granted): void
    {
        $this->notifies = $granted;
        $this->remember();
    }

    #[Poll(1000)]
    public function tick(): void
    {
        $this->endTimerIfDue();
        $this->settleEndedTimers();
    }

    public function isChecked(int $index): bool
    {
        $text = $this->recipe['ingredients'][$index]['text'] ?? null;

        return $text !== null && ($this->checked[$index] ?? null) === $text;
    }

    /** @param  array<string, mixed>  $row */
    public function isHeading(array $row): bool
    {
        return ($row['type'] ?? null) === 'heading';
    }

    public static function clock(int $seconds): string
    {
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);

        return $hours > 0
            ? sprintf('%d:%02d:%02d', $hours, $minutes, $seconds % 60)
            : sprintf('%d:%02d', $minutes, $seconds % 60);
    }

    public static function minutes(int $seconds): string
    {
        return $seconds >= 3600
            ? rtrim(rtrim(number_format($seconds / 3600, 1), '0'), '.').' hr'
            : max(1, (int) round($seconds / 60)).' min';
    }

    public function render(): View
    {
        return view('native.cook-recipe');
    }

    /**
     * @param  array<string, mixed>  $row
     * @return list<int>
     */
    private function durations(array $row): array
    {
        return collect($row['timers'] ?? [])
            ->pluck('seconds')
            ->filter(fn (mixed $seconds): bool => is_int($seconds) && $seconds > 0 && $seconds <= self::LONGEST_TIMER)
            ->values()
            ->all();
    }

    /**
     * Opened from a link or a notification, cook mode is the only screen on
     * the stack, and iOS ignores a back press there. Go to the recipe instead.
     */
    private function leave(): void
    {
        if ($this->nativeRouter?->isRootScreen()) {
            $this->replace('/recipes/'.$this->param('id'));

            return;
        }

        $this->back();
    }

    /**
     * Stopping an alarm that opens cook mode sends the app its address. Cook
     * mode is already on screen, so stay on it rather than open it again on
     * top of itself.
     *
     * @param  array<string, mixed>  $event
     */
    protected function dispatchNativeEvent(array $event): void
    {
        $uri = ($event['event'] ?? '') === '__deeplink' ? ($event['payload']['uri'] ?? null) : null;

        if (is_string($uri) && rtrim((string) parse_url($uri, PHP_URL_PATH), '/') === "/recipes/{$this->recipeId()}/cook") {
            return;
        }

        parent::dispatchNativeEvent($event);
    }

    /**
     * Takes back the running timer from the last time cook mode was open. The
     * phone may have dropped its alarm since (Android does when exact alarms
     * are switched off, and doesn't bring it back when they're switched on
     * again), or alarms may have been allowed since, so it is set up again.
     * A timer started before each step had its own alarm moves off the
     * recipe's one.
     *
     * @param  array<string, mixed>  $remembered
     */
    private function restoreTimer(array $remembered): void
    {
        if ($this->timerStep === null || $this->timerEndsAt === null || array_key_exists('timerAlert', $remembered)) {
            $this->rescheduleTimer();

            return;
        }

        $this->timerAlert = ($remembered['timerRings'] ?? false) === true ? CookTimerAlert::Alarm->value : CookTimerAlert::Notification->value;

        if (now()->timestamp < $this->timerEndsAt) {
            app(CookTimerAlerts::class)->cancelOneForTheRecipe($this->recipeId());
        }

        $this->rescheduleTimer();
        $this->remember();
    }

    private function rescheduleTimer(): void
    {
        if ($this->recipe === null || $this->timerStep === null || $this->timerEndsAt === null || now()->timestamp >= $this->timerEndsAt) {
            return;
        }

        $this->timerAlert = app(CookTimerAlerts::class)
            ->schedule($this->recipeId(), $this->recipeName(), $this->timerStep, CarbonImmutable::createFromTimestamp($this->timerEndsAt))
            ->value;
        $this->remember();
    }

    /**
     * Moves the running timer to the ended ones once its time is up. Until
     * cook mode has looked at it, its alarm is left alone: it may be ringing
     * or snoozed.
     */
    private function endTimerIfDue(): void
    {
        if ($this->timerStep === null || $this->timerEndsAt === null || now()->timestamp < $this->timerEndsAt) {
            return;
        }

        $step = $this->timerStep;
        $this->endedTimers[$step] = ['endsAt' => $this->timerEndsAt, 'alert' => $this->timerAlert ?? CookTimerAlert::Notification->value];
        $this->timerPositions[$step] = ($this->timerPositions[$step] ?? 0) + 1;
        $this->clearTimer();
        $this->remember();

        app(CookTimerAlerts::class)->finish($this->recipeId());
    }

    /**
     * Vibrates and shows a toast for each ended timer that nothing told the
     * cook about. This waits while the app is in the background, where the
     * alarm may still ring and a toast would go unseen.
     */
    private function settleEndedTimers(): void
    {
        if ($this->inBackground || $this->endedTimers === []) {
            return;
        }

        $alerts = app(CookTimerAlerts::class);
        $settled = false;

        foreach ($this->endedTimers as $step => $timer) {
            $id = $alerts->alarmId($this->recipeId(), $step);
            $ending = $alerts->settle(
                $this->recipeId(),
                $step,
                $timer['endsAt'],
                CookTimerAlert::tryFrom($timer['alert']) ?? CookTimerAlert::Notification,
                heard: in_array($id, $this->alarmsHeard, true),
                awakeSince: $this->awakeSince,
                notifies: $this->notifies,
            );

            if ($ending === CookTimerEnding::Waiting) {
                continue;
            }

            unset($this->endedTimers[$step]);
            $this->forgetHeard($id);
            $settled = true;

            if ($ending === CookTimerEnding::Missed) {
                Haptics::vibrate();
            }

            if ($ending !== CookTimerEnding::Alerted) {
                Toast::info("Step {$step} timer is done", long: true);
            }
        }

        if ($settled) {
            $this->remember();
        }
    }

    private function hear(string $alarmId): void
    {
        if (! str_starts_with($alarmId, "cook-timer-{$this->recipeId()}-step-") || in_array($alarmId, $this->alarmsHeard, true)) {
            return;
        }

        $this->alarmsHeard[] = $alarmId;
        $this->remember();
    }

    private function forgetHeard(string $alarmId): void
    {
        $this->alarmsHeard = array_values(array_diff($this->alarmsHeard, [$alarmId]));
    }

    private function recipeId(): int
    {
        return (int) $this->param('id');
    }

    private function recipeName(): string
    {
        return (string) ($this->recipe['name'] ?? 'Recipe');
    }

    private function clearTimer(): void
    {
        $this->timerStep = null;
        $this->timerEndsAt = null;
        $this->timerSeconds = 0;
        $this->timerAlert = null;
    }

    private function remember(): void
    {
        unset($this->ingredients, $this->steps, $this->checkedCount, $this->timer, $this->scrollTarget);

        Cache::put($this->cacheKey(), Arr::only(get_object_vars($this), self::REMEMBERED), now()->addHours(12));
    }

    private function cacheKey(): string
    {
        return 'cook-recipe.'.$this->param('id');
    }
}
