<?php

namespace App\Services;

use App\Models\User;

class AchievementService
{
    public function forUser(User $user): array
    {
        $publishedCount = $user->opinions()->published()->count();
        $totalOpinions = $user->opinions()->count();
        $createdAt = $user->created_at;
        $accountAgeDays = $createdAt->diffInDays(now());
        $achievements = [];

        if ($publishedCount >= 1) {
            $achievements[] = [
                'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>',
                'title' => __('First Opinion'),
                'description' => __('Your first opinion has been published'),
                'earned' => true,
                'date' => $this->findFirstPublishedDate($user),
                'locked' => false,
            ];
        } else {
            $achievements[] = [
                'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>',
                'title' => __('First Opinion'),
                'description' => __('Publish your first opinion'),
                'earned' => false,
                'date' => null,
                'locked' => true,
            ];
        }

        if ($publishedCount >= 3) {
            $achievements[] = [
                'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
                'title' => __('Published Author'),
                'description' => __('3 opinions published'),
                'earned' => true,
                'date' => $this->findMilestoneDate($user, 3),
                'locked' => false,
            ];
        } else {
            $achievements[] = [
                'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
                'title' => __('Published Author'),
                'description' => __('Publish 3 opinions'),
                'earned' => false,
                'date' => null,
                'locked' => true,
            ];
        }

        if ($publishedCount >= 5) {
            $achievements[] = [
                'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
                'title' => __('5 Published Opinions'),
                'description' => __('5 opinions published'),
                'earned' => true,
                'date' => $this->findMilestoneDate($user, 5),
                'locked' => false,
            ];
        } else {
            $achievements[] = [
                'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
                'title' => __('5 Published Opinions'),
                'description' => __('Publish 5 opinions'),
                'earned' => false,
                'date' => null,
                'locked' => true,
            ];
        }

        if ($publishedCount >= 10) {
            $achievements[] = [
                'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>',
                'title' => __('10 Published Opinions'),
                'description' => __('10 opinions published'),
                'earned' => true,
                'date' => $this->findMilestoneDate($user, 10),
                'locked' => false,
            ];
        } else {
            $achievements[] = [
                'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>',
                'title' => __('10 Published Opinions'),
                'description' => __('Publish 10 opinions'),
                'earned' => false,
                'date' => null,
                'locked' => true,
            ];
        }

        if ($accountAgeDays >= 30) {
            $achievements[] = [
                'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
                'title' => __('Active Member'),
                'description' => __('Active for 30 days'),
                'earned' => true,
                'date' => $createdAt->addDays(30)->format(__('j F Y')),
                'locked' => false,
            ];
        } else {
            $daysLeft = 30 - $accountAgeDays;
            $achievements[] = [
                'icon' => '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
                'title' => __('Active Member'),
                'description' => $daysLeft > 0
                    ? __('আরও :days দিন সক্রিয় থাকুন', ['days' => $daysLeft])
                    : __('Stay active for 30 days'),
                'earned' => false,
                'date' => null,
                'locked' => true,
            ];
        }

        return $achievements;
    }

    protected function findFirstPublishedDate(User $user): ?string
    {
        $first = $user->opinions()->published()->orderBy('published_at')->first();

        return $first?->published_at?->format(__('j F Y'));
    }

    protected function findMilestoneDate(User $user, int $milestone): ?string
    {
        $opinions = $user->opinions()->published()->orderBy('published_at')->take($milestone)->get();
        if ($opinions->count() < $milestone) {
            return null;
        }
        $last = $opinions->last();

        return $last?->published_at?->format(__('j F Y'));
    }
}
