<?php

namespace App\Support;

use Carbon\CarbonInterface;
use NativePHP\LocalNotifications\Facades\LocalNotifications;
use Techenby\Ring\Facades\Ring;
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
     * Returns whether an alarm will ring when the timer ends.
     */
    public function start(int $recipeId, string $recipeName, int $step, CarbonInterface $endsAt): bool
    {
        $this->clear($recipeId);

        $rings = Ring::at($this->key($recipeId), $endsAt)
            ->title("Step {$step} timer · {$recipeName}")
            ->repeatButton('+1 min', 60)
            ->opens("/recipes/{$recipeId}/cook")
            ->tint('#CC3F2F')
            ->schedule();

        if (! $rings) {
            LocalNotifications::requestPermission();

            LocalNotifications::send($this->key($recipeId))
                ->title("Step {$step} timer is done")
                ->body($recipeName)
                ->delay(max(1, (int) now()->diffInSeconds($endsAt)))
                ->url("/recipes/{$recipeId}/cook");
        }

        $this->startLiveActivity($recipeId, $recipeName, $step, $endsAt);

        return $rings;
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

            $activity = LiveActivity::make($this->key($recipeId), ActivityContent::make($recipeName)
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

    public function clear(int $recipeId): void
    {
        Ring::cancel($this->key($recipeId));
        LocalNotifications::cancel($this->key($recipeId));

        $this->finish($recipeId);
    }

    public function finish(int $recipeId): void
    {
        if (! config('services.sunny.live_activities')) {
            return;
        }

        rescue(function () use ($recipeId): void {
            foreach (LiveActivity::all() as $activity) {
                if ($activity->key === $this->key($recipeId)) {
                    $activity->end();
                }
            }
        }, report: fn (Throwable $e): bool => false);
    }

    private function key(int $recipeId): string
    {
        return "cook-timer-{$recipeId}";
    }
}
