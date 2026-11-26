<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('profile-photos', 'public');
            if ($photoPath === false) {
                throw new \RuntimeException('Unable to save profile photo.');
            }
        }

        try {
            $oldPhotoPath = DB::transaction(function () use ($request, $photoPath) {
                $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
                $oldPhotoPath = $user->profile_photo_path;
                $user->fill($request->safe()->only(['name', 'email']));

                if ($user->isDirty('email')) {
                    $user->email_verified_at = null;
                }

                if ($photoPath !== null) {
                    $user->profile_photo_path = $photoPath;
                }

                $user->save();

                return $oldPhotoPath;
            });
        } catch (\Throwable $exception) {
            if ($photoPath !== null) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        if ($photoPath !== null && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function photo(User $user)
    {
        abort_unless($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path), 404);

        return Storage::disk('public')->response($user->profile_photo_path, null, ['Cache-Control' => 'private, no-cache']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Friendly message first. The RESTRICT foreign key on events.organizer_id is the backup lock.
        // We keep events so the activity history is not lost.
        if ($user->organizedEvents()->exists()) {
            return back()->withErrors([
                'password' => 'You cannot delete your account because you have organized events. Please contact an administrator.',
            ], 'userDeletion');
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
