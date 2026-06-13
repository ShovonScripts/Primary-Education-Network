<?php

namespace App\Http\Controllers\Member;

use App\Enums\EventRegistrationStatus;
use App\Enums\OpinionStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\AchievementService;
use App\Services\DashboardMetricsService;
use App\Services\ProfileCompletionService;
use App\Services\RecentActivityService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        private ProfileCompletionService $profileCompletion,
        private DashboardMetricsService $metrics,
        private RecentActivityService $activity,
        private AchievementService $achievements,
    ) {}

    public function __invoke()
    {
        $user = Auth::user();

        $user->loadMissing([
            'opinions' => fn ($q) => $q->latest()->take(10),
            'teacherProfile',
        ]);

        $stats = $this->metrics->forUser($user);
        $completion = $this->profileCompletion->calculate($user);
        $missingFields = $this->profileCompletion->getMissingFields($user);
        $recentActivities = $this->activity->forUser($user);
        $achievements = $this->achievements->forUser($user);

        $draftOpinions = $user->opinions->filter(fn ($o) => $o->status === OpinionStatus::Draft)->take(2);
        $pendingOpinions = $user->opinions->filter(fn ($o) => $o->status === OpinionStatus::Pending)->take(1);
        $publishedOpinions = $user->opinions->filter(fn ($o) => $o->status === OpinionStatus::Published)->take(5);

        $upcomingEvents = Event::published()
            ->upcoming()
            ->withCount(['registrations' => fn ($q) => $q->where('status', EventRegistrationStatus::Registered)])
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        $myRegistrations = $user->eventRegistrations()
            ->with('event')
            ->where('status', EventRegistrationStatus::Registered)
            ->whereHas('event', fn ($q) => $q->where('start_date', '>', now()))
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $needsProfileAttention = count($missingFields) > 0;
        $completionMessage = $this->completionMessage($completion, $missingFields);

        return view('member.dashboard', compact(
            'stats',
            'completion',
            'completionMessage',
            'needsProfileAttention',
            'recentActivities',
            'achievements',
            'draftOpinions',
            'pendingOpinions',
            'publishedOpinions',
            'upcomingEvents',
            'myRegistrations',
            'user',
        ));
    }

    protected function completionMessage(int $completion, array $missingFields): string
    {
        if ($completion >= 100) {
            return __('Your profile is complete!');
        }

        $count = count($missingFields);
        $fieldLabels = [
            'name' => __('Name'),
            'email' => __('Email'),
            'mobile' => __('Mobile'),
            'dob' => __('Date of Birth'),
            'gender' => __('Gender'),
            'school' => __('Institution'),
            'designation' => __('Designation'),
            'division_id' => __('Division'),
            'district_id' => __('District'),
            'upazila_id' => __('Upazila'),
            'bio' => __('Biography'),
            'specialization' => __('Specialization'),
            'photo' => __('Image'),
        ];

        $firstMissing = $fieldLabels[$missingFields[0] ?? ''] ?? $missingFields[0] ?? '';

        if ($count === 1) {
            return __('শুধুমাত্র :field যোগ করুন', ['field' => $firstMissing]);
        }

        return __('আরও :countটি ধাপ সম্পূর্ণ করলে প্রোফাইল ১০০% হবে', ['count' => $count]);
    }
}
