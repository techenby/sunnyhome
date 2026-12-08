<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Jobs\PrepareTeamExport;
use App\Models\Team;
use App\Models\TeamExport;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class RequestTeamExport
{
    public const int MAX_PER_DAY = 3;

    public function handle(Team $team, User $user): TeamExport
    {
        $pending = $team->exports()->where('user_id', $user->id)->whereNull('completed_at')->first();

        if ($pending !== null) {
            return $pending;
        }

        $key = "team-export:{$user->id}:{$team->id}";

        throw_if(RateLimiter::tooManyAttempts($key, self::MAX_PER_DAY), ValidationException::withMessages([
            'export' => [__('You can download this household :count times a day. Try again tomorrow.', ['count' => self::MAX_PER_DAY])],
        ]));

        RateLimiter::hit($key, 86_400);

        $export = $team->exports()->create(['user_id' => $user->id]);

        dispatch(new PrepareTeamExport($export));

        return $export;
    }
}
