<?php

declare(strict_types=1);

namespace App\Notifications\Auth;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPassword extends BaseResetPassword
{
    /** @param  string  $url */
    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Reset your password'))
            ->line(__('We got a request to reset the password for your SunnyHome account. Choose a new one here.'))
            ->action(__('Reset password'), $url)
            ->line(__('The link works for :count minutes. If you didn’t ask for this, you can ignore this email and your password stays the same.', ['count' => config('auth.passwords.' . config('auth.defaults.passwords') . '.expire')]));
    }
}
