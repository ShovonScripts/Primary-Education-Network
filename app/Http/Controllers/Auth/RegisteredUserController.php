<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\RegistrationService;
use Illuminate\Http\JsonResponse;

class RegisteredUserController extends Controller
{
    public function __construct(
        private RegistrationService $registrationService,
    ) {}

    public function create()
    {
        return view('public.register');
    }

    public function store(RegisterRequest $request): JsonResponse
    {
        $user = $this->registrationService->register($request->validated());

        auth()->login($user);

        return response()->json([
            'success' => true,
            'message' => __('Registration successful! A verification link has been sent to your email.'),
            'redirect' => route('member.dashboard'),
        ]);
    }
}
