<?php

namespace Tests\Unit\Middleware;

use App\Http\Middleware\StructuredRequestLog;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class StructuredRequestLogTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Reset environment to testing for most tests
        app()->detectEnvironment(fn() => 'testing');
    }

    public function test_middleware_returns_response_with_request_id_header(): void
    {
        $middleware = new StructuredRequestLog();
        $request = Request::create('/test', 'GET');
        $mockResponse = new Response('OK');

        $result = $middleware->handle($request, function ($req) use ($mockResponse) {
            return $mockResponse;
        });

        $this->assertInstanceOf(Response::class, $result);
        $this->assertNotEmpty($result->headers->get('X-Request-ID'));
    }

    public function test_middleware_preserves_existing_request_id_header(): void
    {
        $middleware = new StructuredRequestLog();
        $existingId = 'custom-request-id-123';
        $request = Request::create('/test', 'GET');
        $request->headers->set('X-Request-ID', $existingId);

        $result = $middleware->handle($request, fn($req) => new Response('OK'));

        $this->assertEquals($existingId, $result->headers->get('X-Request-ID'));
    }

    public function test_middleware_generates_uuid_when_no_request_id_provided(): void
    {
        $middleware = new StructuredRequestLog();
        $request = Request::create('/test', 'GET');

        $result = $middleware->handle($request, fn($req) => new Response('OK'));

        $requestId = $result->headers->get('X-Request-ID');
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            $requestId
        );
    }

    public function test_middleware_skips_logging_in_testing_environment(): void
    {
        Log::shouldReceive('channel')->never();
        Log::shouldReceive('info')->never();

        $middleware = new StructuredRequestLog();
        $request = Request::create('/test', 'GET');

        $result = $middleware->handle($request, fn($req) => new Response('OK'));

        // Should still set request ID header even when skipping log
        $this->assertNotEmpty($result->headers->get('X-Request-ID'));
    }

    public function test_middleware_logs_to_pen_channel_in_non_testing_environment(): void
    {
        // Force non-testing environment
        app()->detectEnvironment(fn() => 'local');

        Log::shouldReceive('channel')
            ->with('pen')
            ->andReturnSelf();

        Log::shouldReceive('info')
            ->once()
            ->withArgs(function ($message, $data) {
                return $message === 'HTTP Request'
                    && isset($data['method'])
                    && isset($data['uri'])
                    && isset($data['status_code'])
                    && isset($data['duration_ms'])
                    && $data['method'] === 'GET'
                    && $data['status_code'] === 200;
            });

        $middleware = new StructuredRequestLog();
        $request = Request::create('/test', 'GET');

        $middleware->handle($request, fn($req) => new Response('OK'));
    }

    public function test_log_data_contains_expected_keys(): void
    {
        // Force non-testing environment
        app()->detectEnvironment(fn() => 'local');

        $expectedKeys = ['request_id', 'method', 'uri', 'route_name', 'user_id', 'status_code', 'duration_ms', 'ip_address', 'user_agent'];

        Log::shouldReceive('channel')
            ->with('pen')
            ->andReturnSelf();

        Log::shouldReceive('info')
            ->once()
            ->withArgs(function ($message, $data) use ($expectedKeys) {
                return $message === 'HTTP Request'
                    && is_array($data)
                    && count(array_intersect_key(array_flip($expectedKeys), $data)) === count($expectedKeys);
            });

        $middleware = new StructuredRequestLog();
        $request = Request::create('/test', 'GET');

        $middleware->handle($request, fn($req) => new Response('OK'));
    }

    public function test_middleware_calculates_duration_ms(): void
    {
        // Force non-testing environment
        app()->detectEnvironment(fn() => 'local');

        Log::shouldReceive('channel')
            ->with('pen')
            ->andReturnSelf();

        Log::shouldReceive('info')
            ->once()
            ->withArgs(function ($message, $data) {
                return isset($data['duration_ms'])
                    && is_numeric($data['duration_ms'])
                    && $data['duration_ms'] >= 0;
            });

        $middleware = new StructuredRequestLog();
        $request = Request::create('/test', 'GET');

        $middleware->handle($request, function ($req) {
            usleep(5000); // 5ms delay to ensure duration > 0
            return new Response('OK');
        });
    }

    public function test_middleware_includes_user_id_when_authenticated(): void
    {
        // Force non-testing environment
        app()->detectEnvironment(fn() => 'local');

        Log::shouldReceive('channel')
            ->with('pen')
            ->andReturnSelf();

        Log::shouldReceive('info')
            ->once()
            ->withArgs(function ($message, $data) {
                return isset($data['user_id']);
            });

        $member = $this->createMember();

        $middleware = new StructuredRequestLog();
        $request = Request::create('/test', 'GET');
        $request->setUserResolver(fn() => $member);

        $middleware->handle($request, fn($req) => new Response('OK'));
    }
}