<?php

declare(strict_types=1);

namespace App\Actions\Routines;

use App\Models\Routine;
use App\Models\RoutineOccurrence;
use App\Models\RoutineOccurrenceStep;
use App\Models\Team;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

/**
 * Materialises the occurrence and step rows a routine needs for a given day.
 *
 * Every write is idempotent, so the board can call this on render and the
 * nightly command can call it again without duplicating anything.
 */
class GenerateRoutineOccurrences
{
    public const int GENERATES_WITHIN_DAYS = 31;

    /**
     * Generate occurrences for a team from one date through another, inclusive.
     * Omitting the end date generates a single day.
     *
     * @return int the number of occurrences created
     */
    public function handle(Team $team, ?CarbonInterface $from = null, ?CarbonInterface $through = null): int
    {
        $from = CarbonImmutable::parse($from ?? $team->today())->startOfDay();
        $through = CarbonImmutable::parse($through ?? $from)->startOfDay();

        if ($through->lt($from)) {
            return 0;
        }

        $routines = $team->routines()->active()->with('steps')->get();

        if ($routines->isEmpty()) {
            return 0;
        }

        $created = 0;

        foreach ($from->toPeriod($through) as $date) {
            $due = $routines->filter(fn (Routine $routine): bool => $routine->occursOn($date));

            if ($due->isNotEmpty()) {
                $created += $this->generate($due, $date);
            }
        }

        return $created;
    }

    /**
     * Generate the next `$days` of occurrences for every team, starting today.
     *
     * @return int the number of occurrences created
     */
    public function warm(int $days = 7): int
    {
        return Team::query()
            ->lazyById()
            ->sum(fn (Team $team): int => $this->handle(
                $team,
                $team->today(),
                $team->today()->addDays($days - 1),
            ));
    }

    /**
     * The occurrences a team should show for a date, generating them first.
     *
     * @return Collection<int, RoutineOccurrence>
     */
    public function forDate(Team $team, ?CarbonInterface $date = null): Collection
    {
        $date = CarbonImmutable::parse($date ?? $team->today())->startOfDay();

        $daysFromToday = CarbonImmutable::parse($team->today()->toDateString())->diffInDays(CarbonImmutable::parse($date->toDateString()));

        if (abs($daysFromToday) <= self::GENERATES_WITHIN_DAYS) {
            $this->handle($team, $date);
        }

        // Pausing a routine should clear it from today onward without rewriting
        // history, so is_active only filters dates that haven't happened yet.
        $isPast = $date->lt($team->today());

        return RoutineOccurrence::query()
            ->whereHas('routine', fn (Builder $query) => $query
                ->where('team_id', $team->id)
                ->unless($isPast, fn ($query) => $query->where('is_active', true)))
            ->where(fn (Builder $query) => $query
                ->whereHas('routine', fn (Builder $query) => $query->whereDate('starts_on', '<=', $date))
                ->orWhereHas('steps', fn (Builder $query) => $query->whereNotNull('completed_at')))
            ->with(['routine.user', 'steps.step'])
            ->due($date)
            ->get()
            ->sortBy(fn (RoutineOccurrence $occurrence): array => [
                $occurrence->routine->time_of_day->getSortOrder(),
                $occurrence->routine->name,
            ])
            ->values();
    }

    /**
     * @param  EloquentCollection<int, Routine>  $routines
     * @return int the number of occurrences created
     */
    private function generate(EloquentCollection $routines, CarbonInterface $date): int
    {
        $dueOn = $date->toDateString();
        $now = now();

        $created = RoutineOccurrence::insertOrIgnore($routines->map(fn (Routine $routine): array => [
            'routine_id' => $routine->id,
            'due_on' => $dueOn,
            'generated_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ])->values()->all());

        $this->generateSteps($routines, $dueOn);

        return $created;
    }

    /**
     * Add a row for every step the day's occurrences are missing. Steps added
     * to a routine after the fact land here on the next pass; steps removed
     * from it are soft deleted, so they stop generating while past rows survive.
     *
     * @param  EloquentCollection<int, Routine>  $routines
     */
    private function generateSteps(EloquentCollection $routines, string $dueOn): void
    {
        $routines = $routines->filter(fn (Routine $routine): bool => $routine->steps->isNotEmpty());

        if ($routines->isEmpty()) {
            return;
        }

        $occurrences = RoutineOccurrence::query()
            ->whereIn('routine_id', $routines->modelKeys())
            ->where('due_on', $dueOn)
            ->pluck('id', 'routine_id');

        $existing = RoutineOccurrenceStep::query()
            ->whereIn('routine_occurrence_id', $occurrences->values())
            ->get(['routine_occurrence_id', 'routine_step_id'])
            ->map(fn (RoutineOccurrenceStep $step): string => $step->routine_occurrence_id . ':' . $step->routine_step_id);

        $now = now();

        $missing = $routines
            ->filter(fn (Routine $routine): bool => $occurrences->has($routine->id))
            ->flatMap(fn (Routine $routine) => $routine->steps->map(fn ($step): array => [
                'routine_occurrence_id' => $occurrences[$routine->id],
                'routine_step_id' => $step->id,
                'created_at' => $now,
                'updated_at' => $now,
            ]))
            ->reject(fn (array $row): bool => $existing->contains($row['routine_occurrence_id'] . ':' . $row['routine_step_id']));

        if ($missing->isEmpty()) {
            return;
        }

        RoutineOccurrenceStep::insertOrIgnore($missing->values()->all());
    }
}
