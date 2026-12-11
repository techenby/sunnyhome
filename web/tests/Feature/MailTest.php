<?php

use App\Models\User;
use App\Notifications\Auth\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Mail\Transport\ResendTransport;
use Illuminate\Support\Facades\Mail;

test('app email can be sent through Resend', function () {
    config(['services.resend.key' => 're_test_key']);

    expect(Mail::mailer('resend')->getSymfonyTransport())->toBeInstanceOf(ResendTransport::class);
});

test('emails use the SunnyHome layout', function () {
    $html = (string) new ResetPassword('token')->toMail(User::factory()->make())->render();

    expect($html)
        ->toContain('SunnyHome')
        ->toContain(asset('favicons/web-app-manifest-192x192.png'))
        ->toContain('#cc3f2f')
        ->toContain('Button not working?')
        ->not->toContain('Laravel')
        ->not->toContain('Regards,')
        ->not->toContain('position: relative')
        ->not->toContain('box-sizing');
});

test('the verification email links to the signed verify route', function () {
    $user = User::factory()->unverified()->create();

    $mail = new VerifyEmail()->toMail($user);

    expect($mail->subject)->toBe('Verify your email address')
        ->and($mail->actionText)->toBe('Verify email address')
        ->and($mail->actionUrl)->toContain('/email/verify/' . $user->id . '/');
});

test('the password reset email links to the reset page for that address', function () {
    $user = User::factory()->make(['email' => 'nami@strawhat.pirates']);

    $mail = new ResetPassword('reset-token')->toMail($user);

    expect($mail->subject)->toBe('Reset your password')
        ->and($mail->actionUrl)->toBe(url(route('password.reset', ['token' => 'reset-token', 'email' => 'nami@strawhat.pirates'], false)));
});

test('the password reset email keeps a custom reset link', function () {
    ResetPassword::createUrlUsing(fn (User $user, string $token): string => "sunnyhome://reset/{$token}");

    try {
        expect(new ResetPassword('reset-token')->toMail(User::factory()->make())->actionUrl)->toBe('sunnyhome://reset/reset-token');
    } finally {
        ResetPassword::createUrlUsing(null);
    }
});
