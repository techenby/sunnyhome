<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\TeamExportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * @property CarbonImmutable|null $completed_at
 * @property CarbonImmutable|null $expires_at
 */
#[Fillable(['team_id', 'user_id', 'path', 'completed_at', 'expires_at'])]
class TeamExport extends Model
{
    /** @use HasFactory<TeamExportFactory> */
    use HasFactory;
    use Prunable;

    public const int DAYS_AVAILABLE = 7;

    protected static function booted(): void
    {
        static::deleted(function (TeamExport $export): void {
            if ($export->path) {
                Storage::delete($export->path);
            }
        });
    }

    /** @return BelongsTo<Team, $this> */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @param Builder<static> $query */
    #[Scope]
    protected function pending(Builder $query): void
    {
        $query->whereNull('completed_at');
    }

    public function isPending(): bool
    {
        return $this->completed_at === null;
    }

    public function isAvailable(): bool
    {
        return $this->path !== null && $this->expires_at?->isFuture() === true;
    }

    public function fileName(): string
    {
        return str($this->team->name)->slug()->append('-', $this->created_at->format('Y-m-d'), '.zip')->toString();
    }

    /** @return Builder<static> */
    public function prunable(): Builder
    {
        return static::query()
            ->where('expires_at', '<=', now())
            ->orWhere(fn (Builder $query) => $query->whereNull('completed_at')->where('created_at', '<=', now()->subDay()));
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }
}
