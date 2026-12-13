<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Honour X-Forwarded-* from the hosting proxy / load balancer / tunnel
        // (HTTPS detection). Set here, after .env is loaded, not in bootstrap/app.php.
        TrustProxies::at(config('getrider.trusted_proxies'));

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Contact form: a few per minute and a daily cap per IP address.
        RateLimiter::for('contact', function (Request $request) {
            $tooMany = fn () => response()->json([
                'message' => 'Too many messages sent. Please wait a moment or contact us on WhatsApp.',
            ], 429);

            return [
                Limit::perMinute(config('getrider.contact.per_minute'))->by('contact-min:'.$request->ip())->response($tooMany),
                Limit::perDay(config('getrider.contact.per_day'))->by('contact-day:'.$request->ip())->response($tooMany),
            ];
        });

        ResetPassword::createUrlUsing(fn ($user, string $token) => route('admin.password.reset', [
            'token' => $token,
            'email' => $user->getEmailForPasswordReset(),
        ]));

        Paginator::useTailwind();
    }
}
