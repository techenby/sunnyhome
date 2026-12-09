<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

use App\Actions\Newsletter\UpdateNewsletterSubscription;
use App\Models\User;
use Illuminate\Support\Arr;

class UpdateUserProfileInformation
{
    public function __construct(private UpdateNewsletterSubscription $updateNewsletter) {}

    /** @param  array{name?: string, email?: string, newsletter?: bool}  $input */
    public function handle(User $user, array $input): void
    {
        $oldEmail = $user->email;

        $user->fill(Arr::only($input, ['name', 'email']));

        $emailChanged = $user->isDirty('email');

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailChanged) {
            $this->updateNewsletter->changeEmail($user, $oldEmail);
            $user->sendEmailVerificationNotification();
        }

        if (array_key_exists('newsletter', $input)) {
            $this->updateNewsletter->handle($user, (bool) $input['newsletter']);
        }
    }
}
