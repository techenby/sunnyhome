<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Team;
use App\Models\TeamExport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TeamExport> */
class TeamExportFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'team_id' => Team::factory(),
            'user_id' => User::factory(),
        ];
    }

    public function ready(string $path): static
    {
        return $this->state(fn (array $attributes) => [
            'path' => $path,
            'completed_at' => now(),
            'expires_at' => now()->addDays(TeamExport::DAYS_AVAILABLE),
        ]);
    }
}
