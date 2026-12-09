<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TeamExport;
use App\Models\User;

class TeamExportPolicy
{
    public function download(User $user, TeamExport $export): bool
    {
        return $export->user_id === $user->id && $user->belongsToTeam($export->team);
    }
}
