<?php

declare(strict_types=1);

namespace App\Actions\Newsletter;

use App\Models\User;
use Bentonow\BentoLaravel\DataTransferObjects\CommandData;
use Bentonow\BentoLaravel\Enums\Command;
use Bentonow\BentoLaravel\Facades\Bento;
use Bentonow\BentoLaravel\Requests\FindSubscriber;
use Bentonow\BentoLaravel\Requests\SubscriberCommand;
use Illuminate\Support\Str;
use Saloon\Exceptions\Request\RequestException;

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

    public function subscribeEmail(string $email): void
    {
        $user = User::query()->whereRaw('LOWER(email) = ?', [Str::lower($email)])->first();

        if ($user?->newsletter_subscribed_at === null) {
            $user?->update(['newsletter_subscribed_at' => now()]);
        }

        $this->tellBento(fn () => Bento::addSubscriber($user->email ?? $email));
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

    public function checkWithBento(User $user): void
    {
        if ($user->newsletter_subscribed_at === null || ! $this->bentoIsOn()) {
            return;
        }

        $stillSubscribed = rescue(function () use ($user): bool {
            try {
                $subscriber = Bento::send(new FindSubscriber($user->email))->json('data');
            } catch (RequestException $exception) {
                throw_unless($exception->getResponse()->status() === 404, $exception);

                return false;
            }

            return is_array($subscriber) && data_get($subscriber, 'attributes.unsubscribed_at') === null;
        }, true);

        if (! $stillSubscribed) {
            $user->update(['newsletter_subscribed_at' => null]);
        }
    }

    private function tellBento(callable $call): void
    {
        if ($this->bentoIsOn()) {
            rescue($call);
        }
    }

    private function bentoIsOn(): bool
    {
        return app()->isProduction() && filled(config('bentonow.secret_key'));
    }
}
