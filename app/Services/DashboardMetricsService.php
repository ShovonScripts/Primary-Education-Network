<?php

namespace App\Services;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardMetricsService
{
    public function forUser(User $user): array
    {
        $userId = $user->id;

        return Cache::remember("dashboard_metrics_{$userId}", 300, function () use ($user, $userId) {
            $opinions = $user->opinions();

            $total = (clone $opinions)->count();
            $drafts = (clone $opinions)->draft()->count();
            $pending = (clone $opinions)->pending()->count();
            $published = (clone $opinions)->published()->count();

            return [
                'total' => $total,
                'drafts' => $drafts,
                'pending' => $pending,
                'published' => $published,
                'comments' => 0,
                'likes' => 0,
                'change_total' => $this->periodChange($userId),
                'change_published' => $this->periodChange($userId, OpinionStatus::Published),
                'change_pending' => $this->periodChange($userId, OpinionStatus::Pending),
                'change_comments' => __('—'),
                'change_likes' => __('—'),
            ];
        });
    }

    protected function periodChange(int $userId, ?OpinionStatus $status = null): string
    {
        $now = now();
        $periodStart = $now->copy()->subDays(30);

        $builder = Opinion::where('user_id', $userId)->when($status, fn ($q) => $q->where('status', $status));

        $current = (clone $builder)->where('created_at', '>=', $periodStart)->count();
        $previous = (clone $builder)->whereBetween('created_at', [$now->copy()->subDays(60), $periodStart])->count();

        if ($current === 0 && $previous === 0) {
            return __('—');
        }

        if ($previous === 0) {
            return '+' . $current . __('This Month');
        }

        $diff = $current - $previous;
        $prefix = $diff >= 0 ? '+' : '';

        return $prefix . $diff . __('This Month');
    }

    public function forget(int $userId): void
    {
        Cache::forget("dashboard_metrics_{$userId}");
    }
}
