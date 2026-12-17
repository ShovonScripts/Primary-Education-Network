<?php

namespace App\Listeners;

use Illuminate\Queue\Events\JobFailed;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Facades\Log;

/**
 * @codeCoverageIgnore
 */
class QueueMetricSubscriber
{
    protected static array $startTimes = [];

    public function subscribe($events): void
    {
        $events->listen(JobProcessing::class, [self::class, 'handleProcessing']);
        $events->listen(JobProcessed::class, [self::class, 'handleProcessed']);
        $events->listen(JobFailed::class, [self::class, 'handleFailed']);
    }

    public function handleProcessing(JobProcessing $event): void
    {
        static::$startTimes[$event->job->getJobId()] = microtime(true);
    }

    public function handleProcessed(JobProcessed $event): void
    {
        $jobId = $event->job->getJobId();
        $startTime = static::$startTimes[$jobId] ?? null;

        if ($startTime === null) {
            return;
        }

        $durationMs = round((microtime(true) - $startTime) * 1000, 2);
        unset(static::$startTimes[$jobId]);

        Log::channel('pen')->info('Queue Job Completed', [
            'job_class' => get_class($event->job),
            'connection' => $event->connectionName,
            'duration_ms' => $durationMs,
            'status' => 'success',
        ]);
    }

    public function handleFailed(JobFailed $event): void
    {
        $jobId = $event->job->getJobId();
        $startTime = static::$startTimes[$jobId] ?? null;
        $durationMs = $startTime !== null ? round((microtime(true) - $startTime) * 1000, 2) : null;

        if ($startTime !== null) {
            unset(static::$startTimes[$jobId]);
        }

        Log::channel('pen')->info('Queue Job Failed', [
            'job_class' => get_class($event->job),
            'connection' => $event->connectionName,
            'duration_ms' => $durationMs,
            'status' => 'failed',
            'exception_message' => $event->exception->getMessage(),
        ]);
    }
}
