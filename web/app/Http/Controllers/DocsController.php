<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DocsController extends Controller
{
    public function __invoke(Request $request, ?string $path = null): RedirectResponse
    {
        $url = rtrim(config('sunny.docs_url') . '/' . $path, '/');

        if (filled($request->getQueryString())) {
            $url .= '?' . $request->getQueryString();
        }

        return redirect()->away($url, 301);
    }
}
