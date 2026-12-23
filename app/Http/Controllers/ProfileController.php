<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $avatar = $validated['avatar'] ?? null;
        unset($validated['avatar']);

        $user = $request->user();
        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $previousPhotoPath = $user->profile_photo_path;

        if ($avatar) {
            $photoPath = $avatar->store('profile-photos', 'public');

            if ($photoPath === false) {
                throw new \RuntimeException('Unable to store the uploaded profile picture.');
            }

            $user->profile_photo_path = $photoPath;
        }

        $user->save();

        if (
            $avatar &&
            $previousPhotoPath &&
            ! Storage::disk('public')->delete($previousPhotoPath)
        ) {
            Log::warning('Failed to remove a replaced profile picture.', [
                'user_id' => $user->id,
            ]);
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->role === 'admin' && \App\Models\User::where('role', 'admin')->count() <= 1) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'password' => 'The last Admin account cannot be deleted.',
            ])->errorBag('userDeletion');
        }

        if (
            $user->purchases()->exists() ||
            $user->sales()->exists() ||
            $user->payments()->exists() ||
            $user->stockMovements()->exists()
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'password' => 'This account cannot be deleted because transaction or inventory records are associated with it.',
            ])->errorBag('userDeletion');
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
