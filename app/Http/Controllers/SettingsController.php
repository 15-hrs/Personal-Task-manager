<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function edit(Request $request)
    {
        return view('settings', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'theme' => ['required', Rule::in(['light', 'dark'])],
            'reminders_enabled' => ['nullable', 'boolean'],
        ]);

        $user->fill($validated);
        $user->reminders_enabled = $request->boolean('reminders_enabled');
        $user->save();

        return back()->with('status', 'Settings saved.');
    }

    /**
     * Quick theme switch from the topbar — works without a full page reload.
     */
    public function theme(Request $request)
    {
        $validated = $request->validate([
            'theme' => ['required', Rule::in(['light', 'dark'])],
        ]);

        $request->user()->update(['theme' => $validated['theme']]);

        if ($request->wantsJson()) {
            return response()->json(['theme' => $validated['theme']]);
        }

        return back();
    }
}
