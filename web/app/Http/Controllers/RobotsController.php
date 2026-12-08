<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        $lines = filled(config('sunny.website_url'))
            ? ['User-agent: *', 'Disallow: /', 'Allow: /docs', '', 'Sitemap: ' . route('laradocs.sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines) . "\n", headers: ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
