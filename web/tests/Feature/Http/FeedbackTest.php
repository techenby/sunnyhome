<?php

use App\Notifications\FeedbackReceived;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    Notification::fake();
    config(['sunny.website_url' => 'https://sunnyhome.app', 'sunny.feedback_email' => 'andy@sunnyhome.app']);
});

test('feedback from the roadmap page is emailed to andy and goes back to the thanks page', function () {
    $this->post(route('feedback.store'), [
        'message' => 'Meal planning would change our week.',
        'about' => 'Meal planning',
        'email' => 'nami@example.com',
    ])
        ->assertRedirect('https://sunnyhome.app/roadmap/thanks')
        ->assertStatus(303);

    Notification::assertSentOnDemand(FeedbackReceived::class, function (FeedbackReceived $notification, array $channels, AnonymousNotifiable $notifiable) {
        $mail = $notification->toMail($notifiable);

        return $notifiable->routes['mail'] === 'andy@sunnyhome.app'
            && $notification->message === 'Meal planning would change our week.'
            && $mail->subject === 'Roadmap feedback: Meal planning'
            && $mail->replyTo === [['nami@example.com', null]];
    });
});

test('the item and email are optional', function () {
    $this->post(route('feedback.store'), ['message' => 'A chore chart for the dog.'])
        ->assertRedirect('https://sunnyhome.app/roadmap/thanks');

    Notification::assertSentOnDemand(FeedbackReceived::class, function (FeedbackReceived $notification, array $channels, AnonymousNotifiable $notifiable) {
        $mail = $notification->toMail($notifiable);

        return $mail->subject === 'Roadmap feedback: something not on the list'
            && $mail->replyTo === []
            && in_array('They left no email, so there is no way to reply.', $mail->introLines);
    });
});

test('markdown in feedback is shown as plain text', function () {
    $this->post(route('feedback.store'), ['message' => "[Click me](https://spam.example)\n\nSecond paragraph"]);

    Notification::assertSentOnDemand(FeedbackReceived::class, function (FeedbackReceived $notification, array $channels, AnonymousNotifiable $notifiable) {
        $lines = $notification->toMail($notifiable)->introLines;

        return in_array('\[Click me\]\(https://spam.example\)', $lines) && in_array('Second paragraph', $lines);
    });
});

test('bad feedback goes back to the try again page', function (array $input) {
    $this->post(route('feedback.store'), $input)
        ->assertRedirect('https://sunnyhome.app/roadmap/try-again');

    Notification::assertNothingSent();
})->with([
    'no message' => [['email' => 'nami@example.com']],
    'message too long' => [['message' => str_repeat('a', 5001)]],
    'not an email' => [['message' => 'Hi', 'email' => 'nami']],
]);

test('a filled honeypot looks like it worked but sends nothing', function () {
    $this->post(route('feedback.store'), ['message' => 'Buy now', 'website' => 'https://spam.example'])
        ->assertRedirect('https://sunnyhome.app/roadmap/thanks');

    Notification::assertNothingSent();
});

test('one network can only send a few messages an hour', function () {
    $this->freezeSecond();

    foreach (range(1, 5) as $attempt) {
        $this->post(route('feedback.store'), ['message' => "Idea {$attempt}"])
            ->assertRedirect('https://sunnyhome.app/roadmap/thanks');
    }

    $this->post(route('feedback.store'), ['message' => 'Idea 6'])
        ->assertRedirect('https://sunnyhome.app/roadmap/try-again');

    Notification::assertSentOnDemandTimes(FeedbackReceived::class, 5);
});

test('the website can post to it without a csrf token', function () {
    expect(Route::getRoutes()->getByName('feedback.store')->excludedMiddleware())
        ->toContain(PreventRequestForgery::class);
});
