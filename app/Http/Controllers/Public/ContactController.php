<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'mobile' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'in:membership,training,partnership,volunteer,feedback,other'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'agree' => ['accepted'],
        ]);

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['mobile'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        return redirect(route('contact') . '#form')
            ->with('success', __('আপনার বার্তা সফলভাবে পাঠানো হয়েছে। আমরা শীঘ্রই উত্তর দেব।'));
    }
}
