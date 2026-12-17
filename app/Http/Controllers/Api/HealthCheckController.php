<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

class HealthCheckController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $start = microtime(true);
        $checks = [
            'database' => $this->checkDatabase(),
            'cache' => $this->checkCache(),
            'storage' => $this->checkStorage(),
            'queue' => $this->checkQueue(),
            'schedule' => $this->checkSchedule(),
        ];
        $duration = round((microtime(true) - $start) * 1000, 2);

        $healthy = collect($checks)->every(fn ($c) => $c['healthy']);

        return response()->json([
            'status' => $healthy ? 'healthy' : 'degraded',
            'timestamp' => now()->toIso8601String(),
            'duration_ms' => $duration,
            'checks' => $checks,
        ])->header('X-Health-Status', $healthy ? 'healthy' : 'degraded');
    }

    protected function checkDatabase(): array
    {
        try {
            DB::select('SELECT 1');
            return ['healthy' => true, 'message' => 'Database connection is OK'];
        } catch (\Exception $e) {
            return ['healthy' => false, 'message' => config('app.debug') ? $e->getMessage() : 'Database check failed'];
        }
    }

    protected function checkCache(): array
    {
        try {
            Cache::store(config('cache.default'))->set('health_check', true, 10);
            $result = Cache::store(config('cache.default'))->get('health_check');
            return ['healthy' => $result === true, 'message' => 'Cache is ' . ($result ? 'OK' : 'unreachable')];
        } catch (\Exception $e) {
            return ['healthy' => false, 'message' => config('app.debug') ? $e->getMessage() : 'Cache check failed'];
        }
    }

    protected function checkStorage(): array
    {
        try {
            $disk = Storage::disk('public');
            $disk->put('health_check.txt', 'ok');
            $exists = $disk->exists('health_check.txt');
            $disk->delete('health_check.txt');
            return ['healthy' => $exists, 'message' => 'Storage is ' . ($exists ? 'writable' : 'unreachable')];
        } catch (\Exception $e) {
            return ['healthy' => false, 'message' => config('app.debug') ? $e->getMessage() : 'Storage check failed'];
        }
    }

    protected function checkQueue(): array
    {
        try {
            $connection = config('queue.default');
            $failed = DB::table('failed_jobs')->count();
            return [
                'healthy' => true,
                'message' => "Queue driver: {$connection}, failed jobs: {$failed}",
                'connection' => $connection,
                'failed_jobs' => $failed,
            ];
        } catch (\Exception $e) {
            return ['healthy' => false, 'message' => config('app.debug') ? $e->getMessage() : 'Queue check failed'];
        }
    }

    protected function checkSchedule(): array
    {
        $lastSchedule = Cache::get('last_schedule_run');
        $healthy = $lastSchedule !== null && $lastSchedule->diffInMinutes(now()) < 10;

        return [
            'healthy' => $healthy,
            'message' => $lastSchedule
                ? 'Last run: ' . $lastSchedule->diffForHumans()
                : 'No schedule run detected',
            'last_run' => $lastSchedule?->toIso8601String(),
        ];
    }

    public function storageDetails(): JsonResponse
    {
        $publicDisk = Storage::disk('public');
        $publicFiles = $this->getDirectorySize($publicDisk, '/');
        $publicPercent = $publicFiles['total'] > 0 ? round(($publicFiles['used'] / $publicFiles['total']) * 100, 1) : 0;

        $localDisk = Storage::disk('local');
        $localFiles = $this->getDirectorySize($localDisk, '/');
        $localPercent = $localFiles['total'] > 0 ? round(($localFiles['used'] / $localFiles['total']) * 100, 1) : 0;

        $uploadCount = $publicDisk->exists('opinions') ? count($publicDisk->allFiles('opinions')) : 0;
        $uploadCount += $publicDisk->exists('events') ? count($publicDisk->allFiles('events')) : 0;
        $uploadCount += $publicDisk->exists('resources') ? count($publicDisk->allFiles('resources')) : 0;
        $uploadCount += $publicDisk->exists('settings') ? count($publicDisk->allFiles('settings')) : 0;
        $uploadCount += $publicDisk->exists('photos') ? count($publicDisk->allFiles('photos')) : 0;

        return response()->json([
            'public' => [
                'used' => $this->formatBytes($publicFiles['used']),
                'files' => $publicFiles['count'],
                'percent' => $publicPercent,
            ],
            'local' => [
                'used' => $this->formatBytes($localFiles['used']),
                'files' => $localFiles['count'],
                'percent' => $localPercent,
            ],
            'upload_count' => $uploadCount,
        ]);
    }

    private function getDirectorySize($disk, string $directory): array
    {
        try {
            $files = $disk->allFiles($directory);
            $size = 0;
            foreach ($files as $file) {
                $size += $disk->size($file);
            }
            return ['used' => $size, 'count' => count($files), 'total' => 50 * 1024 * 1024];
        } catch (\Exception) {
            return ['used' => 0, 'count' => 0, 'total' => 50 * 1024 * 1024];
        }
    }

    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        return round($bytes / pow(1024, $pow), $precision) . ' ' . $units[$pow];
    }
}
