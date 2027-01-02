<?php

namespace App\Support;

use App\Enums\CookTimerAlert;
use App\Enums\CookTimerEnding;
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
     * How long cook mode waits on an ended timer before deciding nothing
     * rang. An alarm can take a second to start, and word that it was
     * stopped a second to arrive.
     */
    private const SETTLE_SECONDS = 5;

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
     * Sets up what tells the cook the step's timer is done, replacing what
     * was set up for it before. Each step has its own alarm, so starting one
     * step's timer leaves another step's snoozed "+1 min" ringing. The
     * alarm is scheduled before the notification is removed, so a timer is
     * never left with neither.
     *
     * While iOS hasn't asked about alarms yet, scheduling one would wait on
     * the permission prompt and hold up the screen, so this asks without
     * waiting and sends a notification for now. Cook mode schedules again
     * once the answer arrives, or the next time it opens.
     */
    public function schedule(int $recipeId, string $recipeName, int $step, CarbonInterface $endsAt): CookTimerAlert
    {
        $id = $this->alarmId($recipeId, $step);
        $status = Ring::status();

        if ($status->authorization === Authorization::NotDetermined && isIos()) {
            Ring::requestPermission();

            $this->notify($recipeId, $recipeName, $step, $endsAt);

            return CookTimerAlert::Notification;
        }

        $rings = Ring::at($id, $endsAt)
            ->title("Step {$step} timer · {$recipeName}")
            ->repeatButton('+1 min', 60)
            ->opens("/recipes/{$recipeId}/cook")
            ->tint('#CC3F2F')
            ->schedule();

        if ($rings) {
            LocalNotifications::cancel($id);

            return $status->exact ? CookTimerAlert::Alarm : CookTimerAlert::LateAlarm;
        }

        Ring::cancel($id);
        LocalNotifications::requestPermission();

        $this->notify($recipeId, $recipeName, $step, $endsAt);

        return CookTimerAlert::Notification;
    }

    /**
     * Decides whether anything told the cook that a step's timer ended. Only
     * call this while the app is in the foreground: a late alarm that hasn't
     * rung yet is cancelled, since cook mode alerts the cook itself.
     *
     * @param  bool  $heard  The phone said the alarm was stopped or snoozed.
     * @param  int  $awakeSince  When cook mode was last opened or brought back to the foreground.
     * @param  bool  $notifies  The cook allowed notifications.
     */
    public function settle(int $recipeId, int $step, int $endedAt, CookTimerAlert $alert, bool $heard, int $awakeSince, bool $notifies): CookTimerEnding
    {
        if ($alert === CookTimerAlert::Notification) {
            return $notifies ? CookTimerEnding::Alerted : CookTimerEnding::Missed;
        }

        if ($heard) {
            return CookTimerEnding::Alerted;
        }

        $id = $this->alarmId($recipeId, $step);
        $alarm = collect(Ring::scheduled())->first(fn (ScheduledAlarm $alarm): bool => $alarm->id === $id);

        if ($alarm !== null && ($alarm->ringing || $alarm->firesAt->timestamp > $endedAt + self::SETTLE_SECONDS)) {
            return CookTimerEnding::Alerted;
        }

        $status = Ring::status();
        $allowed = $status->authorization === Authorization::Authorized;
        $now = now()->timestamp;

        if ($alarm !== null) {
            if ($alert === CookTimerAlert::Alarm && $allowed && $status->exact && $now - $endedAt <= self::SETTLE_SECONDS) {
                return CookTimerEnding::Waiting;
            }

            Ring::cancel($id);

            return CookTimerEnding::Missed;
        }

        if (! $allowed) {
            return CookTimerEnding::Missed;
        }

        if ($now < max($endedAt, $awakeSince) + self::SETTLE_SECONDS) {
            return CookTimerEnding::Waiting;
        }

        return $awakeSince <= $endedAt ? CookTimerEnding::Missed : CookTimerEnding::Unknown;
    }

    private function notify(int $recipeId, string $recipeName, int $step, CarbonInterface $endsAt): void
    {
        LocalNotifications::send($this->alarmId($recipeId, $step))
            ->title("Step {$step} timer is done")
            ->body($recipeName)
            ->scheduledAt($endsAt)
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
        Ring::cancel($this->alarmId($recipeId, $step));
        LocalNotifications::cancel($this->alarmId($recipeId, $step));
    }

    /**
     * Cancels the alarm and notification of a timer started before each step
     * had its own, which used the recipe's id alone.
     */
    public function cancelOneForTheRecipe(int $recipeId): void
    {
        Ring::cancel("cook-timer-{$recipeId}");
        LocalNotifications::cancel("cook-timer-{$recipeId}");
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

    public function alarmId(int $recipeId, int $step): string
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
