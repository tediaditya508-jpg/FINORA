<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Readiness probe for deployment platforms. It is registered
            // outside the web middleware group on purpose: it must keep
            // answering even when sessions or cookies are misconfigured.
            Route::get('/health/ready', function () {
                $checks = [
                    'app_key' => false,
                    'database' => false,
                    'session_table' => null,
                ];

                try {
                    $checks['app_key'] = Crypt::decryptString(
                        Crypt::encryptString('finora-health-check')
                    ) === 'finora-health-check';
                } catch (\Throwable) {
                    // APP_KEY is missing, malformed, or has the wrong length.
                }

                try {
                    DB::select('select 1');
                    $checks['database'] = true;
                } catch (\Throwable) {
                    // The database is unreachable or the credentials are wrong.
                }

                if ($checks['database'] && config('session.driver') === 'database') {
                    try {
                        $checks['session_table'] = Schema::hasTable(
                            config('session.table', 'sessions')
                        );
                    } catch (\Throwable) {
                        $checks['session_table'] = false;
                    }
                }

                $healthy = $checks['app_key']
                    && $checks['database']
                    && $checks['session_table'] !== false;

                return response()
                    ->json([
                        'status' => $healthy ? 'ok' : 'degraded',
                        'checks' => $checks,
                    ], $healthy ? 200 : 503)
                    ->header('Cache-Control', 'no-store');
            })->name('health.ready');
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Railway terminates TLS at its edge and forwards plain HTTP to the
        // container. Trust its forwarded headers so Laravel sees the original
        // HTTPS scheme and host; otherwise asset()/@vite emit http:// URLs
        // that browsers block as mixed content.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO,
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
