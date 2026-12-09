<?php

declare(strict_types=1);

namespace App\Notifications\Teams;

use App\Models\Team;
use App\Notifications\Concerns\EscapesMarkdown;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeamExportFailed extends Notification
{
    use EscapesMarkdown;

    public function __construct(public Team $team) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('We couldn’t make your download of :teamName', ['teamName' => $this->team->name]))
            ->line(__('Something went wrong while we were putting together your copy of :teamName.', ['teamName' => $this->plain($this->team->name)]))
            ->line(__('It doesn’t count toward your downloads for today, so you can ask for it again from the team’s settings.'))
            ->action(__('Open team settings'), route('teams.edit', $this->team));
    }
}
