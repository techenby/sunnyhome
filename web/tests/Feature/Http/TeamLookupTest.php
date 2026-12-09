<?php

use App\Models\KioskDevice;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\actingAs;

$queriesOn = fn (string $table): array => collect(DB::getQueryLog())
    ->filter(fn (array $query): bool => str_contains($query['query'], 'from "' . $table . '"'))
    ->values()
    ->all();

test('looks up the team in the url once per kiosk page', function () use ($queriesOn) {
    $user = User::factory()->create();
    $slug = $user->currentTeam->slug;

    DB::enableQueryLog();

    actingAs($user)
        ->get(route('kiosk.calendar'))
        ->assertOk();

    $slugLookups = collect($queriesOn('teams'))
        ->filter(fn (array $query): bool => in_array($slug, $query['bindings'], true));

    expect($slugLookups)->toHaveCount(1);
});

test('looks up the paired kiosk once per kiosk page', function () use ($queriesOn) {
    $user = User::factory()->create();
    $device = KioskDevice::factory()->paired($user, $user->currentTeam)->create();

    DB::enableQueryLog();

    actingAs($user)
        ->withSession(['kiosk_device_id' => $device->id])
        ->get(route('kiosk.calendar'))
        ->assertOk();

    expect($queriesOn('kiosk_devices'))->toHaveCount(1);
});
