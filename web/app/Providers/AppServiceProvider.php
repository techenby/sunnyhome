<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Middleware\EnsureTeamMembership;
use App\Http\Middleware\RestrictKioskSession;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterval;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Head\Enums\ImageType;
use Laravel\Head\Enums\OgType;
use Laravel\Head\Enums\TwitterCard;
use Laravel\Head\ErrorPages;
use Laravel\Head\Facades\Head;
use Laravel\Head\HeadBuilder;
use Laravel\Passport\Passport;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureDefaults();
        Livewire::addPersistentMiddleware([EnsureEmailIsVerified::class, EnsureTeamMembership::class, RestrictKioskSession::class]);
        $this->configureHead();
        $this->configurePassport();
        $this->configureAuthEmails();
    }

    protected function configureAuthEmails(): void
    {
        VerifyEmail::toMailUsing(fn (object $notifiable, string $url) => (new MailMessage)
            ->subject(__('Verify your email address'))
            ->line(__('Verify this email address to use it with your SunnyHome account.'))
            ->action(__('Verify email address'), $url)
            ->line(__('The link works for :count minutes. If you didn’t ask for this, you can ignore this email.', ['count' => config('auth.verification.expire', 60)])));
    }

    protected function configureHead(): void
    {
        Head::defaults(fn (HeadBuilder $head) => $head
            ->title(config('app.name'), suffix: ' - ' . config('app.name'))
            ->description(__('Recipes, lists, routines, calendars, and everything in storage, shared with your whole family. On the web, on your phone, and on the wall.'))
            ->canonical()
            ->og(type: OgType::Website, siteName: config('app.name'))
            ->ogImage(asset('images/og-image.png'), alt: __('SunnyHome: your household, organized'), width: 1200, height: 630, type: ImageType::Png)
            ->twitter(card: TwitterCard::SummaryWithLargeImage)
            ->icon('/favicons/favicon-96x96.png', type: ImageType::Png, sizes: '96x96')
            ->favicon('/favicons/favicon.svg', type: ImageType::Svg)
            ->link('shortcut icon', '/favicons/favicon.ico')
            ->appleTouchIcon('/favicons/apple-touch-icon.png', sizes: '180x180')
            ->appleWebAppTitle('SunnyHome')
            ->manifest('/favicons/site.webmanifest'));

        Head::errors(fn (ErrorPages $errors) => $errors
            ->defaults(title: __('Something went wrong'))
            ->status(401, title: __('Log in'))
            ->status(403, title: __('No access'))
            ->status(404, title: __('Page not found'))
            ->status(419, title: __('Page expired'))
            ->status(429, title: __('Too many requests'))
            ->status(503, title: __('Down for maintenance')));
    }

    protected function configurePassport(): void
    {
        Passport::authorizationView(function (array $parameters) {
            Head::title('Authorize app');

            return view('pages::auth.oauth-authorize', $parameters);
        });

        Passport::tokensExpireIn(CarbonInterval::day());
        Passport::refreshTokensExpireIn(CarbonInterval::days(90));
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null
        );
    }
}
