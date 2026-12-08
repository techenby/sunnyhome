<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WebsitePageController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $websiteUrl = config('sunny.website_url');

        if (filled($websiteUrl)) {
            return redirect()->away($websiteUrl . '/' . $request->path(), 301);
        }

        abort(404);
    }
}
