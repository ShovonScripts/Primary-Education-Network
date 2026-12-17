<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private array $groupLabels = [
        'general' => 'General',
        'system' => 'System',
        'seo' => 'SEO',
        'appearance' => 'Appearance',
        'notifications' => 'Notifications',
        'social' => 'Social Links',
        'footer' => 'Footer',
    ];

    public function index(): View
    {
        $settings = Setting::all()->groupBy('group');

        $tabs = $settings->map(function ($groupSettings, $group) {
            return [
                'key' => $group,
                'label' => $this->groupLabels[$group] ?? $group,
                'settings' => $groupSettings->map(fn ($s) => [
                    'key' => $s->key,
                    'value' => $s->value,
                    'type' => $s->type,
                    'label' => $s->label ?? $s->key,
                ])->values(),
            ];
        })->values();

        $adminUsers = User::whereHas('roles', fn ($q) => $q->where('name', 'admin'))
            ->orderBy('created_at', 'desc')
            ->get(['id', 'name', 'email', 'created_at', 'last_login_at']);

        return view('admin.settings.index', compact('tabs', 'adminUsers'));
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = $request->except('_token', '_method');

        foreach ($settings as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if (! $setting) {
                continue;
            }

            if ($value instanceof UploadedFile) {
                if ($setting->value) {
                    Storage::disk('public')->delete($setting->value);
                }
                $value = $value->store('settings/'.$setting->group, 'public');
            } elseif (is_array($value)) {
                $value = json_encode($value);
            }

            $setting->update(['value' => $value]);
        }

        return redirect()->route('admin.settings')
            ->with('success', __('Settings have been updated successfully.'));
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $user->assignRole('admin');

        return redirect()->route('admin.settings', ['defaultTab' => 'admins'])
            ->with('success', __('Admin user :name has been created.', ['name' => $user->name]));
    }
}
