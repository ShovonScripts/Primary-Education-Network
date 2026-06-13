<?php

use App\Http\Middleware\EnsureApproved;
use App\Http\Middleware\EnsureProfileComplete;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\StructuredRequestLog;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(StructuredRequestLog::class);
        $middleware->alias([
            'approved' => EnsureApproved::class,
            'role' => EnsureRole::class,
            'profile.complete' => EnsureProfileComplete::class,
        ]);

        RedirectIfAuthenticated::redirectUsing(function (Request $request) {
            if ($request->user()?->isAdmin()) {
                return route('admin.dashboard');
            }

            return route('member.dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->reportable(function (Throwable $e) {
            Log::channel('pen')->info('Exception', [
                'request_id' => request()->header('X-Request-ID') ?? 'none',
                'user_id' => auth()->id(),
                'exception_class' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        });
    })->create();
