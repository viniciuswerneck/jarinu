<?php

namespace App\Providers;

use App\Support\AdminPendingQueue;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(AdminPendingQueue::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        VerifyEmail::toMailUsing(fn (object $notifiable, string $url) => (new MailMessage)
            ->subject('Confirme seu e-mail no Tem em Jarinu')
            ->greeting("Olá, {$notifiable->name}!")
            ->line('Falta só um passo para ativar sua conta no Tem em Jarinu: confirme que este e-mail é seu.')
            ->action('Confirmar e-mail', $url)
            ->line('O link vale por 60 minutos. Se você não criou esta conta, pode ignorar este e-mail.')
            ->salutation('Até já, equipe Tem em Jarinu'));

        RateLimiter::for('business-submissions', function (Request $request) {
            return Limit::perHour(5)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('classified-submissions', function (Request $request) {
            return Limit::perHour(10)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('contact-messages', function (Request $request) {
            return Limit::perHour(5)->by($request->ip());
        });

        RateLimiter::for('business-corrections', function (Request $request) {
            return Limit::perHour(5)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('business-reviews', function (Request $request) {
            return Limit::perHour(10)->by($request->user()?->id ?: $request->ip());
        });
    }
}
