<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

use App\Actions\Newsletter\UpdateNewsletterSubscription;
use App\Actions\Teams\CreateTeam;
use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\TeamInvitation;
use App\Models\User;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Throwable;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    public const int ACCOUNTS_PER_NETWORK_PER_DAY = 10;

    public function __construct(
        private CreateTeam $createTeam,
        private UpdateNewsletterSubscription $updateNewsletter,
    ) {}

    /** @param  array<string, string>  $input */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
            'newsletter' => ['sometimes', 'boolean'],
        ])->validate();

        $limitKey = 'sign-up:' . request()->ip();

        throw_if(RateLimiter::hit($limitKey, 86400) > self::ACCOUNTS_PER_NETWORK_PER_DAY, ValidationException::withMessages([
            'email' => [__('Too many accounts have been created from this network today. Please try again tomorrow.')],
        ]));

        try {
            $user = $this->createUser($input);
        } catch (Throwable $exception) {
            RateLimiter::decrement($limitKey, 86400);

            throw $exception;
        }

        $this->updateNewsletter->handle($user, filter_var($input['newsletter'] ?? false, FILTER_VALIDATE_BOOLEAN));

        return $user;
    }

    /** @param  array<string, string>  $input */
    private function createUser(array $input): User
    {
        return DB::transaction(function () use ($input) {
            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
                'onboarded_at' => $this->hasPendingInvitation($input['email']) ? now() : null,
            ]);

            $this->createTeam->handle($user, $user->name . "'s Team", isPersonal: true);

            return $user;
        });
    }

    private function hasPendingInvitation(string $email): bool
    {
        return TeamInvitation::query()
            ->whereRaw('LOWER(email) = ?', [Str::lower($email)])
            ->where(fn (Builder $query) => $query->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->exists();
    }
}
