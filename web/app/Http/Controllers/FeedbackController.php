<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Notifications\FeedbackReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;

class FeedbackController extends Controller
{
    public const string HONEYPOT = 'website';

    public function __invoke(Request $request): RedirectResponse
    {
        if ($request->filled(self::HONEYPOT)) {
            return self::backToWebsite('roadmap/thanks');
        }

        $validator = Validator::make($request->only('message', 'about', 'email'), [
            'message' => ['required', 'string', 'max:5000'],
            'about' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
        ]);

        if ($validator->fails()) {
            return self::backToWebsite('roadmap/try-again');
        }

        ['message' => $message, 'about' => $about, 'email' => $email] = $validator->validated() + ['about' => null, 'email' => null];

        Notification::route('mail', config('sunny.feedback_email'))
            ->notify(new FeedbackReceived($message, $about, $email));

        return self::backToWebsite('roadmap/thanks');
    }

    public static function backToWebsite(string $path): RedirectResponse
    {
        return redirect()->away((config('sunny.website_url') ?: url('/')) . '/' . $path, 303);
    }
}
