<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AccountSettingsController extends Controller
{
    /**
     * Show the account settings form.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('user.account-settings', compact('user'));
    }

    /**
     * Update the authenticated user's profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'userName' => 'required|string|max:255',
            'gender' => 'nullable|in:Male,Female',
            'age' => 'nullable|integer|min:0',
            'biodata' => 'nullable|string|max:255',
            'travelPreference' => 'nullable|string|max:255',
            'profileImg' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        // Handle profile image upload
        if ($request->hasFile('profileImg')) {
            $path = $request->file('profileImg')->store('profile', 'public');
            $validated['profileImg'] = $path;
        }

        $user->update($validated);

        return redirect()->route('account.settings')->with('success', 'Profile updated successfully!');
    }

    /**
     * Delete the authenticated user's account.
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password' => 'required|string',
        ]);

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'The password is incorrect.']);
        }

        // Delete profile image if exists
        if ($user->profileImg) {
            Storage::disk('public')->delete($user->profileImg);
        }

        // Delete the user (cascade will handle related records)
        Auth::logout();
        $user->delete();

        return redirect()->route('login')->with('success', 'Your account has been deleted successfully.');
    }
}
