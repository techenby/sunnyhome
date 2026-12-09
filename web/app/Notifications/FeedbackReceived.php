<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Notifications\Concerns\EscapesMarkdown;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class FeedbackReceived extends Notification implements ShouldQueue
{
    use EscapesMarkdown;

    use Queueable;

    public function __construct(
        public string $message,
        public ?string $about = null,
        public ?string $email = null,
    ) {
        //
    }

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject(__('Roadmap feedback: :about', ['about' => Str::limit($this->about ?: __('something not on the list'), 60)]))
            ->greeting(__('New feedback from the roadmap page'))
            ->line(__('About: :about', ['about' => $this->plain($this->about ?: __('Something not on the list'))]));

        foreach (Str::of($this->message)->trim()->split('/\R{2,}/') as $paragraph) {
            $mail->line($this->plain($paragraph));
        }

        if ($this->email) {
            return $mail
                ->line(__('They would like a reply at :email.', ['email' => $this->plain($this->email)]))
                ->replyTo($this->email);
        }

        return $mail->line(__('They left no email, so there is no way to reply.'));
    }
}
