<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OpinionStatus;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Opinion;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalMembers = User::count();
        $activeUsers = User::where('status', UserStatus::Active)->count();
        $opinions = Opinion::count();
        $events = Event::count();
        $upcomingEvents = Event::published()->upcoming()->count();

        $pendingOpinions = Opinion::where('status', OpinionStatus::Pending)->count();
        $publishedToday = Opinion::where('status', OpinionStatus::Published)
            ->whereDate('published_at', today())
            ->count();
        $totalOpinions = Opinion::count();
        $totalAuthors = User::whereHas('opinions')->count();

        $pendingDraftCount = Opinion::where('status', OpinionStatus::Draft)->count();
        $publishedThisMonth = Opinion::where('status', OpinionStatus::Published)
            ->whereYear('published_at', now()->year)
            ->whereMonth('published_at', now()->month)
            ->count();
        $rejectedCount = Opinion::where('status', OpinionStatus::Rejected)->count();

        $recentOpinions = Opinion::with('author:id,name')
            ->whereIn('status', [OpinionStatus::Pending, OpinionStatus::Draft])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentMembers = User::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMembers', 'activeUsers', 'opinions', 'events', 'upcomingEvents',
            'pendingOpinions', 'publishedToday', 'totalOpinions', 'totalAuthors',
            'pendingDraftCount', 'publishedThisMonth', 'rejectedCount',
            'recentOpinions', 'recentMembers'
        ));
    }
}
