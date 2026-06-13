<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\NotificationPreference;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService,
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();

        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $unreadCount = $this->notificationService->getUnreadCount($user);
        $preferences = NotificationPreference::getDefaults($user->id);

        return view('member.notifications.index', compact(
            'notifications', 'unreadCount', 'preferences'
        ));
    }

    public function read(Request $request, string $id)
    {
        $this->notificationService->markAsRead($request->user(), $id);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back();
    }

    public function readAll(Request $request)
    {
        $this->notificationService->markAllAsRead($request->user());

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back();
    }

    public function preferences(Request $request)
    {
        $preferences = NotificationPreference::getDefaults($request->user()->id);

        return view('member.notifications.preferences', compact('preferences'));
    }

    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'opinion_approved' => 'boolean',
            'opinion_rejected' => 'boolean',
            'opinion_published' => 'boolean',
            'event_registration' => 'boolean',
            'event_reminder' => 'boolean',
            'resource_published' => 'boolean',
        ]);

        NotificationPreference::updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        return back()->with('success', __('Notification preferences have been saved'));
    }
}
