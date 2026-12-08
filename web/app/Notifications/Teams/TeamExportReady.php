<?php

declare(strict_types=1);

namespace App\Notifications\Teams;

use App\Models\TeamExport;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class TeamExportReady extends Notification
{
    public function __construct(public TeamExport $export) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $team = $this->plain($this->export->team->name);

        return (new MailMessage)
            ->subject(__('Your download of :teamName is ready', ['teamName' => $this->export->team->name]))
            ->line(__('Your copy of everything in :teamName is ready to download.', ['teamName' => $team]))
            ->action(__('Download'), URL::temporarySignedRoute('team-exports.download', $this->export->expires_at, ['export' => $this->export]))
            ->line(__('You’ll need to sign in to download it. The link works for :days days, then the file is deleted.', ['days' => TeamExport::DAYS_AVAILABLE]));
    }

    private function plain(string $text): string
    {
        return addcslashes($text, '\\`*_[]()#!|~');
    }
}
