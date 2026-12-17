<?php

namespace App\Http\Middleware;

use App\Enums\UserStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->status === UserStatus::Pending) {
            return redirect()->route('verification.notice')->withErrors([
                'email' => __('Your account has not been approved yet. You can login after approval.'),
            ]);
        }

        if ($user->status === UserStatus::Suspended) {
            auth()->logout();

            return redirect()->route('login')->withErrors([
                'email' => __('Your account has been suspended. Contact an administrator for details.'),
            ]);
        }

        if ($user->status === UserStatus::Rejected) {
            auth()->logout();

            return redirect()->route('login')->withErrors([
                'email' => __('Your account has been rejected. Contact an administrator for details.'),
            ]);
        }

        return $next($request);
    }
}
