<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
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

        return view('admin.notifications.index', compact('notifications', 'unreadCount'));
    }

    public function read(Request $request, string $id)
    {
        $this->notificationService->markAsRead($request->user(), $id);

        return back();
    }

    public function readAll(Request $request)
    {
        $this->notificationService->markAllAsRead($request->user());

        return back();
    }

    public function broadcast(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|in:opinion_approved,opinion_rejected,opinion_published,event_registration,event_reminder,resource_published',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $users = $validated['user_ids']
            ? User::whereIn('id', $validated['user_ids'])->get()
            : User::all();

        foreach ($users as $user) {
            $this->notificationService->send($user, $validated['type'], []);
        }

        return back()->with('success', __('Notification has been sent'));
    }
}
