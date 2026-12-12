<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WeatherIconController extends Controller
{
    public function __invoke(string $code): Response
    {
        $png = Cache::rememberForever("weather-icon:{$code}", fn (): string => base64_encode(
            Http::timeout(10)->get("https://openweathermap.org/img/wn/{$code}@2x.png")->throw()->body(),
        ));

        return response(base64_decode($png), headers: ['Content-Type' => 'image/png']);
    }
}
