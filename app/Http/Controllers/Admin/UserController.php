<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserStatus;
use App\Events\UserApproved;
use App\Events\UserRejected;
use App\Events\UserSuspended;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('roles', 'teacherProfile');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => User::count(),
            'active' => User::where('status', UserStatus::Active)->count(),
            'pending' => User::where('status', UserStatus::Pending)->count(),
            'suspended' => User::where('status', UserStatus::Suspended)->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    public function show(User $user): View
    {
        $user->load('roles', 'teacherProfile', 'division', 'district', 'upazila');

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $user->load('division', 'district', 'upazila');

        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $user->update($data);

        return redirect()->route('admin.members.show', $user)
            ->with('success', __(':name এর তথ্য আপডেট করা হয়েছে।', ['name' => $user->name]));
    }

    public function approve(User $user): RedirectResponse
    {
        $user->update(['status' => UserStatus::Active]);

        UserApproved::dispatch($user, Auth::user());

        return back()->with('success', __(':name অনুমোদিত হয়েছেন।', ['name' => $user->name]));
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update(['status' => UserStatus::Rejected]);

        UserRejected::dispatch($user, Auth::user(), $data['reason'] ?? null);

        return back()->with('success', __(':name প্রত্যাখ্যান করা হয়েছে।', ['name' => $user->name]));
    }

    public function suspend(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update(['status' => UserStatus::Suspended]);

        UserSuspended::dispatch($user, Auth::user(), $data['reason'] ?? null);

        return back()->with('success', __(':name স্থগিত করা হয়েছে।', ['name' => $user->name]));
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('error', __('Cannot delete the admin account.'));
        }

        $user->delete();

        return back()->with('success', __(':name মুছে ফেলা হয়েছে।', ['name' => $user->name]));
    }
}
