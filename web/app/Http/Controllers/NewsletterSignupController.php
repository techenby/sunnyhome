<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Newsletter\UpdateNewsletterSubscription;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class NewsletterSignupController extends Controller
{
    public const string HONEYPOT = 'website';

    public function __invoke(Request $request, UpdateNewsletterSubscription $newsletter): RedirectResponse
    {
        if ($request->filled(self::HONEYPOT)) {
            return self::backToWebsite('newsletter/thanks');
        }

        $validator = Validator::make($request->only('email'), [
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        if ($validator->fails()) {
            return self::backToWebsite('newsletter/try-again');
        }

        $email = $validator->validated()['email'];

        User::query()
            ->whereRaw('LOWER(email) = ?', [Str::lower($email)])
            ->whereNull('newsletter_subscribed_at')
            ->first()
            ?->update(['newsletter_subscribed_at' => now()]);

        $newsletter->subscribe($email);

        return self::backToWebsite('newsletter/thanks');
    }

    public static function backToWebsite(string $path): RedirectResponse
    {
        return redirect()->away((config('sunny.website_url') ?: url('/')) . '/' . $path, 303);
    }
}
