<?php

declare(strict_types=1);

namespace App\Actions\Newsletter;

use App\Models\User;
use Bentonow\BentoLaravel\DataTransferObjects\CommandData;
use Bentonow\BentoLaravel\Enums\Command;
use Bentonow\BentoLaravel\Facades\Bento;
use Bentonow\BentoLaravel\Requests\SubscriberCommand;

class UpdateNewsletterSubscription
{
    public function handle(User $user, bool $subscribed): void
    {
        if ($subscribed === ($user->newsletter_subscribed_at !== null)) {
            return;
        }

        $user->update(['newsletter_subscribed_at' => $subscribed ? now() : null]);

        $this->tellBento(fn () => $subscribed
            ? Bento::addSubscriber($user->email)
            : Bento::removeSubscriber($user->email));
    }

    public function changeEmail(User $user, string $oldEmail): void
    {
        if ($user->newsletter_subscribed_at === null || $oldEmail === $user->email) {
            return;
        }

        $this->tellBento(fn () => Bento::send(new SubscriberCommand(collect([
            new CommandData(Command::CHANGE_EMAIL, $oldEmail, $user->email),
        ]))));
    }

    private function tellBento(callable $call): void
    {
        if (app()->isProduction() && filled(config('bentonow.secret_key'))) {
            rescue($call);
        }
    }
}
