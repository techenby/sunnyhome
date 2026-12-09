<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Actions\Teams\BuildTeamExport;
use App\Actions\Teams\RequestTeamExport;
use App\Models\TeamExport;
use App\Notifications\Teams\TeamExportFailed;
use App\Notifications\Teams\TeamExportReady;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\File;
use Illuminate\Support\Facades\File as Files;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class PrepareTeamExport implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $timeout = 170;

    public bool $deleteWhenMissingModels = true;

    public function __construct(public TeamExport $export) {}

    public function handle(BuildTeamExport $build): void
    {
        $export = $this->export->load(['team', 'user']);
        $zip = $build->handle($export->team, $export->user);

        try {
            if (! $export->newQuery()->whereKey($export->id)->pending()->exists()) {
                return;
            }

            $path = Storage::putFileAs("exports/{$export->team_id}", new File($zip), $export->id . '-' . bin2hex(random_bytes(16)) . '.zip');

            throw_if($path === false, RuntimeException::class, 'Could not store the household download.');
        } finally {
            Files::delete($zip);
        }

        $completed = $export->newQuery()->whereKey($export->id)->pending()->update([
            'path' => $path,
            'completed_at' => now(),
            'expires_at' => now()->addDays(TeamExport::DAYS_AVAILABLE),
        ]);

        if ($completed === 0) {
            Storage::delete($path);

            return;
        }

        $export->user->notify(new TeamExportReady($export->refresh()));
    }

    public function failed(?Throwable $exception): void
    {
        $export = $this->export->load(['team', 'user']);

        RateLimiter::increment(RequestTeamExport::limiterKey($export->team, $export->user), 86_400, -1);

        $export->user->notify(new TeamExportFailed($export->team));
        $export->delete();
    }
}
