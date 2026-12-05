<?php

namespace App\Providers;

use App\Models\SavingsGoal;
use App\Models\SavingsTransaction;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Railway terminates TLS before requests reach PHP, so production URL
        // generation is forced to HTTPS even without an incoming request
        // (console commands, queued work). Local/testing keep their scheme.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Every bound savings goal or transaction must belong to the signed-in user.
        Route::bind('savingsGoal', function (string $value) {
            $user = request()->user();

            abort_unless($user !== null, 404);

            return $user->savingsGoals()->whereKey($value)->firstOrFail();
        });

        Route::bind('savingsTransaction', function (string $value) {
            $user = request()->user();

            abort_unless($user !== null, 404);

            return $user->savingsTransactions()->with('savingsGoal')->whereKey($value)->firstOrFail();
        });
    }
}
