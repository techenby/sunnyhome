<?php

declare(strict_types=1);

namespace App\Mcp\Tools\Teams;

use App\Actions\Teams\RequestTeamExport;
use App\Models\TeamExport;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;

#[IsIdempotent]
#[Description('Email the user a download link for a copy of everything in the current team: recipes (including schema.org files other recipe apps can import), lists, routines and their history, inventory, photos, members and calendar names. The zip is built in the background, and only the user can open the link, after signing in to SunnyHome, for 7 days. Nothing is returned to you, so tell the user to check their email. Limited to 3 a day per team.')]
class ExportTeam extends Tool
{
    public function handle(Request $request, RequestTeamExport $requestTeamExport): Response
    {
        $user = $request->user();
        $team = $user instanceof User ? $user->currentTeam : null;

        if (! $user instanceof User || $team === null) {
            return Response::error('Team not found.');
        }

        Gate::forUser($user)->authorize('view', $team);

        $requestTeamExport->handle($team, $user);

        return Response::text("A copy of \"{$team->name}\" is being prepared. A download link will be emailed to {$user->email}; it works for " . TeamExport::DAYS_AVAILABLE . ' days.');
    }
}
