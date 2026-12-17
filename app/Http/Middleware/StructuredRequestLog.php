<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class StructuredRequestLog
{
    public function handle(Request $request, Closure $next): Response
    {
        $requestId = $request->header('X-Request-ID') ?? (string) Str::uuid();
        $startTime = microtime(true);

        /** @var Response $response */
        $response = $next($request);

        $durationMs = round((microtime(true) - $startTime) * 1000, 2);

        // Attach request ID to response headers for traceability (always, even in testing)
        $response->headers->set('X-Request-ID', $requestId);

        if (app()->environment('testing')) {
            return $response;
        }

        $logData = [
            'request_id' => $requestId,
            'method' => $request->method(),
            'uri' => $request->getPathInfo(),
            'route_name' => $request->route()?->getName() ?? 'none',
            'user_id' => $request->user()?->id ?? null,
            'status_code' => $response->getStatusCode(),
            'duration_ms' => $durationMs,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ];

        Log::channel('pen')->info('HTTP Request', $logData);

        return $response;
    }
}
