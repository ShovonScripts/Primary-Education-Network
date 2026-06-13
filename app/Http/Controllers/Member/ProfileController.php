<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\UpdateProfileRequest;
use App\Models\Division;
use App\Services\ProfileCompletionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function __construct(
        private ProfileCompletionService $profileCompletion,
    ) {}

    public function edit()
    {
        $user = Auth::user()->load(['division', 'district', 'upazila']);
        $divisions = Division::with('districts.upazilas')->get();
        $completion = $this->profileCompletion->calculate($user);

        return view('member.profile', compact('user', 'divisions', 'completion'));
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $user->update($data);

        return redirect()->route('member.profile')
            ->with('success', __('Profile has been updated successfully.'));
    }
}
