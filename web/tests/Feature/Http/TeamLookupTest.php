<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\actingAs;

test('looks up the team in the url once per kiosk page', function () {
    $user = User::factory()->create();

    DB::enableQueryLog();

    actingAs($user)
        ->get(route('kiosk.calendar'))
        ->assertOk();

    $slugLookups = collect(DB::getQueryLog())
        ->filter(fn (array $query): bool => str_contains($query['query'], 'from "teams" where "slug"'));

    expect($slugLookups)->toHaveCount(1);
});
