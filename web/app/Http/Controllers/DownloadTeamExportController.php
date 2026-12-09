<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\TeamExport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class DownloadTeamExportController extends Controller
{
    public function __invoke(TeamExport $export): RedirectResponse
    {
        Gate::authorize('download', $export);

        abort_unless($export->isAvailable(), 404);

        return redirect()->away(Storage::temporaryUrl($export->path, now()->addMinutes(5), [
            'ResponseContentDisposition' => 'attachment; filename="' . $export->fileName() . '"',
        ]));
    }
}
