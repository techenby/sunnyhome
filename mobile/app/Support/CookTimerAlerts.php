<?php

namespace App\Support;

use App\Enums\CookTimerAlert;
use Carbon\CarbonInterface;
use NativePHP\LocalNotifications\Facades\LocalNotifications;
use Techenby\Ring\Authorization;
use Techenby\Ring\Facades\Ring;
use Techenby\Ring\ScheduledAlarm;
use Throwable;
use Vos\LiveActivities\ActivityContent;
use Vos\LiveActivities\ActivityIcon;
use Vos\LiveActivities\Facades\LiveActivities;
use Vos\LiveActivities\LiveActivity;

/**
 * What a cook mode timer shows outside the app: an alarm that rings when it
 * ends (a notification where alarms can't ring) and a countdown on the lock
 * screen while it runs. None of them keeps PHP running, so all are set up
 * front and cleared the next time cook mode is open.
 */
class CookTimerAlerts
{
    /**
     * How long after a timer ends cook mode still counts as having been open
     * for it. Cook mode checks every second, so later than this the cook was
     * away and any alarm has already rung.
     */
    private const OPEN_AT_END_SECONDS = 5;

    /**
     * Sets up the alerts for a step's timer and shows it on the lock screen.
     */
    public function start(int $recipeId, string $recipeName, int $step, CarbonInterface $endsAt): CookTimerAlert
    {
        $this->finish($recipeId);

        $alert = $this->schedule($recipeId, $recipeName, $step, $endsAt);

        $this->startLiveActivity($recipeId, $recipeName, $step, $endsAt);

        return $alert;
    }

    /**
     * Sets up what tells the cook the step's timer is done. Each step has its
     * own alarm, so starting one step's timer leaves another step's snoozed
     * "+1 min" ringing.
     *
     * While iOS hasn't asked about alarms yet, scheduling one would wait on
     * the permission prompt and hold up the screen, so this asks without
     * waiting and sends a notification for now. The answer arrives as a
     * PermissionChanged event, and the caller schedules again.
     */
    public function schedule(int $recipeId, string $recipeName, int $step, CarbonInterface $endsAt): CookTimerAlert
    {
        $this->cancel($recipeId, $step);

        $status = Ring::status();

        if ($status->authorization === Authorization::NotDetermined && isIos()) {
            Ring::requestPermission();

            $this->notify($recipeId, $recipeName, $step, $endsAt);

            return CookTimerAlert::Notification;
        }

        $rings = Ring::at($this->key($recipeId, $step), $endsAt)
            ->title("Step {$step} timer · {$recipeName}")
            ->repeatButton('+1 min', 60)
            ->opens("/recipes/{$recipeId}/cook")
            ->tint('#CC3F2F')
            ->schedule();

        if ($rings) {
            return $status->exact ? CookTimerAlert::Alarm : CookTimerAlert::LateAlarm;
        }

        LocalNotifications::requestPermission();

        $this->notify($recipeId, $recipeName, $step, $endsAt);

        return CookTimerAlert::Notification;
    }

    /**
     * Whether the step's alarm is ringing, or rang while the cook was away.
     * Alarms can be switched off in Settings while a timer runs, which
     * silences it, so this asks the phone again rather than trusting what
     * it said when the timer started.
     */
    public function rings(int $recipeId, int $step, int $endedAt): bool
    {
        $status = Ring::status();

        if ($status->authorization !== Authorization::Authorized || ! $status->exact) {
            return false;
        }

        if (now()->timestamp - $endedAt > self::OPEN_AT_END_SECONDS) {
            return true;
        }

        return collect(Ring::scheduled())->contains(fn (ScheduledAlarm $alarm): bool => $alarm->id === $this->key($recipeId, $step));
    }

    private function notify(int $recipeId, string $recipeName, int $step, CarbonInterface $endsAt): void
    {
        LocalNotifications::send($this->key($recipeId, $step))
            ->title("Step {$step} timer is done")
            ->body($recipeName)
            ->delay(max(1, (int) now()->diffInSeconds($endsAt)))
            ->url("/recipes/{$recipeId}/cook");
    }

    private function startLiveActivity(int $recipeId, string $recipeName, int $step, CarbonInterface $endsAt): void
    {
        if (! config('services.sunny.live_activities')) {
            return;
        }

        rescue(function () use ($recipeId, $recipeName, $step, $endsAt): void {
            $capabilities = LiveActivities::capabilities();

            if (! $capabilities->supported || ! $capabilities->enabled) {
                return;
            }

            $activity = LiveActivity::make($this->activityKey($recipeId), ActivityContent::make($recipeName)
                ->subtitle("Step {$step} timer")
                ->countdown($endsAt)
                ->icon(ActivityIcon::Utensils)
                ->color('#CC3F2F'));

            if (filled($scheme = config('nativephp.deeplink_scheme'))) {
                $activity->withLink("{$scheme}://recipes/{$recipeId}/cook");
            }

            $activity->start();
        }, report: false);
    }

    public function clear(int $recipeId, int $step): void
    {
        $this->cancel($recipeId, $step);

        $this->finish($recipeId);
    }

    /**
     * Cancels the step's alarm and notification, or silences its alarm if it
     * is ringing.
     */
    public function cancel(int $recipeId, int $step): void
    {
        Ring::cancel($this->key($recipeId, $step));
        LocalNotifications::cancel($this->key($recipeId, $step));
    }

    public function finish(int $recipeId): void
    {
        if (! config('services.sunny.live_activities')) {
            return;
        }

        rescue(function () use ($recipeId): void {
            foreach (LiveActivity::all() as $activity) {
                if ($activity->key === $this->activityKey($recipeId)) {
                    $activity->end();
                }
            }
        }, report: fn (Throwable $e): bool => false);
    }

    private function key(int $recipeId, int $step): string
    {
        return "cook-timer-{$recipeId}-step-{$step}";
    }

    /**
     * Cook mode runs one timer at a time, so the lock screen shows one
     * countdown per recipe.
     */
    private function activityKey(int $recipeId): string
    {
        return "cook-timer-{$recipeId}";
    }
}
