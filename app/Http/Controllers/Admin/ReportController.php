<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Opinion;
use App\Models\Event;
use App\Models\Resource;
use App\Models\ContactMessage;
use App\Enums\UserStatus;
use App\Enums\OpinionStatus;
use App\Enums\EventStatus;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'total_members' => User::count(),
            'pending_members' => User::where('status', UserStatus::Pending)->count(),
            'active_members' => User::where('status', UserStatus::Active)->count(),
            'suspended_members' => User::where('status', UserStatus::Suspended)->count(),
            'opinions_pending' => Opinion::where('status', OpinionStatus::Pending)->count(),
            'opinions_published' => Opinion::where('status', OpinionStatus::Published)->count(),
            'opinions_rejected' => Opinion::where('status', OpinionStatus::Rejected)->count(),
            'opinions_total' => Opinion::count(),
            'events_total' => Event::count(),
            'events_upcoming' => Event::where('start_date', '>', now())->count(),
            'events_published' => Event::where('status', EventStatus::Published)->count(),
            'resources_total' => Resource::count(),
            'resources_published' => Resource::where('is_published', true)->count(),
            'contact_messages_unread' => ContactMessage::whereNull('read_at')->count(),
        ];

        return view('admin.reports.index', compact('stats'));
    }
}
