<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\KioskDevice;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;

class KioskTeam
{
    public static function inKioskSession(): bool
    {
        return session()->has('kiosk_device_id');
    }

    public static function device(): ?KioskDevice
    {
        $user = Auth::user();

        if (! $user || ! self::inKioskSession()) {
            return null;
        }

        $key = 'kiosk_device.' . $user->getAuthIdentifier() . '.' . session('kiosk_device_id');
        $attributes = request()->attributes;

        if (! $attributes->has($key)) {
            $device = KioskDevice::query()
                ->paired()
                ->whereBelongsTo($user)
                ->with('team')
                ->whereKey(session('kiosk_device_id'))
                ->first();

            $attributes->set($key, $device?->hasLostAccess() ? null : $device);
        }

        return $attributes->get($key);
    }

    public static function resolve(): Team
    {
        if (self::inKioskSession()) {
            return self::device()?->team ?? abort(403);
        }

        $team = request()->route('current_team');

        return $team instanceof Team ? $team : Auth::user()->currentTeam;
    }
}
