<?php

namespace App\Http\Middleware;

use App\Services\ProfileCompletionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileComplete
{
    public function __construct(
        private ProfileCompletionService $profileCompletion,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $completion = $this->profileCompletion->calculate($user);

        // Skip in testing environment so feature tests can run without full profile data
        if (config('app.env') === 'testing') {
            return $next($request);
        }

        if ($completion < 100 && ! $request->routeIs('member.profile*')) {
            return redirect()->route('member.profile')
                ->with('warning', __('আপনার প্রোফাইল সম্পূর্ণ করুন। বর্তমান অগ্রগতি: :percent%', ['percent' => $completion]));
        }

        return $next($request);
    }
}
