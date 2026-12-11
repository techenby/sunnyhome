<?php

declare(strict_types=1);

namespace App\Notifications\Teams;

use App\Models\TeamInvitation as TeamInvitationModel;
use App\Notifications\Concerns\EscapesMarkdown;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeamInvitation extends Notification implements ShouldQueue
{
    use EscapesMarkdown;

    use Queueable;

    public function __construct(public TeamInvitationModel $invitation)
    {
        //
    }

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $team = $this->invitation->team;
        $inviter = $this->invitation->inviter;

        return (new MailMessage)
            ->subject(__(':inviterName invited you to join :teamName', ['inviterName' => $inviter->name, 'teamName' => $team->name]))
            ->line(__(':inviterName invited you to join :teamName on SunnyHome, to share recipes, lists, routines, calendars, and everything in storage.', [
                'inviterName' => $this->plain($inviter->name),
                'teamName' => $this->plain($team->name),
            ]))
            ->action(__('See the invitation'), route('login', ['invitation' => $this->invitation->code]))
            ->line(__('Log in, or create an account with this email address if you don’t have one yet, then accept or decline it.'));
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'invitation_id' => $this->invitation->id,
            'team_id' => $this->invitation->team_id,
            'team_name' => $this->invitation->team->name,
            'role' => $this->invitation->role->value,
        ];
    }
}
