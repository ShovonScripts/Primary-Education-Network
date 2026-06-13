<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('public.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();

        if ($user->status === UserStatus::Suspended) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => __('Your account has been suspended. Contact an administrator for details.'),
            ]);
        }

        if ($user->status === UserStatus::Rejected) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => __('Your account has been rejected. Contact an administrator for details.'),
            ]);
        }

        $request->session()->regenerate();

        $user->update(['last_login_at' => now()]);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('member.dashboard'));
    }

    public function destroy(): RedirectResponse
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    }
}
