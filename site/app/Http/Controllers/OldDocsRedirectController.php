<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\OldDocsUrls;
use Illuminate\Http\RedirectResponse;

class OldDocsRedirectController
{
    public function __invoke(string $section, ?string $path = null): RedirectResponse
    {
        $target = OldDocsUrls::target(trim("{$section}/{$path}", '/'))
            ?? OldDocsUrls::target($section);

        return redirect()->away($target, 301)->setContent(view('docs.redirect', [
            'target' => $target,
            'anchors' => OldDocsUrls::anchors($target),
        ])->render());
    }
}
