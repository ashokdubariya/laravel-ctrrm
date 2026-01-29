<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Show user profile.
     */
    public function show()
    {
        $user = auth()->user();
        return view('profile.show', compact('user'));
    }

    /**
     * Update user profile.
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'timezone' => 'nullable|string|max:50',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle avatar upload first
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && \Storage::exists('public/' . $user->avatar)) {
                \Storage::delete('public/' . $user->avatar);
            }
            // Store new avatar with proper extension
            $file = $request->file('avatar');
            $extension = $file->getClientOriginalExtension();
            $filename = uniqid() . '.' . $extension;
            $avatarPath = $file->storeAs('avatars', $filename, 'public');
            $validated['avatar'] = $avatarPath;
        } else {
            // Remove avatar from validated data if not uploading
            unset($validated['avatar']);
        }

        // Update user with all validated data (including avatar if uploaded)
        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Remove user avatar.
     */
    public function removeAvatar(Request $request)
    {
        $user = auth()->user();

        if ($user->avatar && \Storage::exists('public/' . $user->avatar)) {
            \Storage::delete('public/' . $user->avatar);
        }

        $user->update(['avatar' => null]);

        return back()->with('success', 'Avatar removed successfully.');
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    /**
     * Update notification preferences.
     */
    public function updatePreferences(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'email_notifications' => 'boolean',
            'daily_digest' => 'boolean',
            'alert_threshold' => 'nullable|integer|min:0|max:100',
        ]);

        // Store preferences in user meta or settings table
        $user->update([
            'preferences' => array_merge($user->preferences ?? [], $validated),
        ]);

        return back()->with('success', 'Preferences updated successfully.');
    }
}
