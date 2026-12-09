<?php

declare(strict_types=1);

namespace App\Actions\Teams;

use App\Jobs\PrepareTeamExport;
use App\Models\Team;
use App\Models\TeamExport;
use App\Models\User;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class RequestTeamExport
{
    public const int MAX_PER_DAY = 3;

    public function handle(Team $team, User $user): TeamExport
    {
        $key = self::limiterKey($team, $user);

        try {
            [$export, $created] = Cache::lock("{$key}:lock", 10)->block(5, fn (): array => $this->findOrCreate($team, $user, $key));
        } catch (LockTimeoutException) {
            throw ValidationException::withMessages([
                'export' => [__('Your download is already being set up. Try again in a moment.')],
            ]);
        }

        if ($created) {
            dispatch(new PrepareTeamExport($export));
        }

        return $export;
    }

    public static function limiterKey(Team $team, User $user): string
    {
        return "team-export:{$user->id}:{$team->id}";
    }

    /** @return array{TeamExport, bool} */
    private function findOrCreate(Team $team, User $user, string $key): array
    {
        $pending = $team->exports()->where('user_id', $user->id)->pending()->first();

        if ($pending !== null) {
            return [$pending, false];
        }

        throw_if(RateLimiter::tooManyAttempts($key, self::MAX_PER_DAY), ValidationException::withMessages([
            'export' => [__('You can download this household :count times a day. Try again tomorrow.', ['count' => self::MAX_PER_DAY])],
        ]));

        RateLimiter::hit($key, 86_400);

        return [$team->exports()->create(['user_id' => $user->id]), true];
    }
}
