<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\OpinionStatusHistory;
use App\Models\User;
use Illuminate\Support\Collection;

class RecentActivityService
{
    public function forUser(User $user, int $limit = 10): Collection
    {
        $activities = Activity::where('user_id', $user->id)
            ->with('subject')
            ->latest()
            ->take($limit)
            ->get()
            ->map(fn ($a) => $this->formatActivity($a));

        $opinionIds = $user->opinions()->pluck('id');

        if ($opinionIds->isNotEmpty()) {
            $histories = OpinionStatusHistory::whereIn('opinion_id', $opinionIds)
                ->with('opinion')
                ->latest()
                ->take($limit)
                ->get()
                ->map(fn ($h) => $this->formatStatusHistory($h));

            $merged = $activities->concat($histories);
        } else {
            $merged = $activities;
        }

        return $merged->sortByDesc('timestamp')->take($limit)->values();
    }

    protected function formatActivity(Activity $activity): array
    {
        $colorMap = [
            'opinion_submitted' => 'warning',
            'opinion_approved' => 'active',
            'opinion_rejected' => 'danger',
            'opinion_published' => 'success',
            'user_registered' => 'info',
            'profile_updated' => 'info',
        ];

        $color = $colorMap[$activity->type?->value] ?? '';

        $subjectLabel = '';
        if ($activity->subject) {
            $subjectLabel = match ($activity->subject_type) {
                'App\Models\Opinion' => $activity->subject->title ?? '',
                default => class_basename($activity->subject_type ?? ''),
            };
        }

        return [
            'icon' => $this->iconSvg($activity->type?->value ?? ''),
            'color' => $color,
            'text' => $subjectLabel
                ? '<strong>' . e($activity->type?->label() ?? '') . '</strong> &mdash; ' . e($subjectLabel)
                : '<strong>' . e($activity->type?->label() ?? '') . '</strong>',
            'time' => $activity->created_at->diffForHumans(),
            'timestamp' => $activity->created_at,
        ];
    }

    protected function formatStatusHistory(OpinionStatusHistory $history): array
    {
        $toStatus = $history->to_status?->value ?? '';
        $title = $history->opinion?->title ?? '';

        $labelMap = [
            'draft' => __('Draft Created'),
            'pending' => __('Opinion Submitted'),
            'approved' => __('Opinion Approved'),
            'published' => __('Opinion Published'),
            'rejected' => __('Opinion Rejected'),
        ];

        $colorMap = [
            'draft' => 'neutral',
            'pending' => 'warning',
            'approved' => 'active',
            'published' => 'success',
            'rejected' => 'danger',
        ];

        $label = $labelMap[$toStatus] ?? __('Status Changed');
        $color = $colorMap[$toStatus] ?? '';

        return [
            'icon' => $this->iconSvg('status_changed'),
            'color' => $color,
            'text' => '<strong>' . e($label) . '</strong> &mdash; ' . e($title),
            'time' => $history->created_at->diffForHumans(),
            'timestamp' => $history->created_at,
        ];
    }

    protected function iconSvg(string $type): string
    {
        $icons = [
            'opinion_submitted' => '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg>',
            'opinion_approved' => '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>',
            'opinion_rejected' => '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
            'opinion_published' => '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>',
            'user_registered' => '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>',
            'profile_updated' => '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
            'status_changed' => '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>',
        ];

        return $icons[$type] ?? '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><circle cx="12" cy="12" r="10"/></svg>';
    }
}
