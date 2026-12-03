<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('settings.edit', [
            'user' => $user,
            'unreadNotifications' => $user->unreadNotifications()->count(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'dashboard_period' => ['required', Rule::in(['7d', '30d', '3m', '1y'])],
            'notify_transactions' => ['nullable', 'boolean'],
            'notify_goal_completed' => ['nullable', 'boolean'],
        ]);

        /** @var User $user */
        $user = $request->user();

        $user->update([
            'dashboard_period' => $validated['dashboard_period'],
            'notify_transactions' => $request->boolean('notify_transactions'),
            'notify_goal_completed' => $request->boolean('notify_goal_completed'),
        ]);

        return redirect()
            ->route('settings.edit')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}
