<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\TeamExport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadTeamExportController extends Controller
{
    public function __invoke(Request $request, TeamExport $export): RedirectResponse
    {
        abort_unless($export->user_id === $request->user()->id && $request->user()->belongsToTeam($export->team), 403);
        abort_unless($export->isAvailable(), 404);

        return redirect()->away(Storage::temporaryUrl($export->path, now()->addMinutes(5), [
            'ResponseContentDisposition' => 'attachment; filename="' . $export->fileName() . '"',
        ]));
    }
}
