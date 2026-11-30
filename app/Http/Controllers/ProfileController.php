<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\EmailChanged;
use DB;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    public function artist(User $user)
    {
        Gate::authorize('update', $user);

        $user->update(['is_artist' => ! $user->is_artist]);

        return back()->withInput();
    }

    public function icon(User $user)
    {
        return response($user->icon)
            ->header('Content-Type', $user->icon_mime_type)
            ->header('Content-Disposition', 'inline');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        Gate::authorize('update', $user);

        $request->validate([
            'username' => ['required', 'string', 'min:2', 'max:32', 'lowercase', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', Password::default()],
            'biography' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'image', 'mimes:webp', 'max:1024'],
        ]);

        $originalMail = $user->email;

        $data = [
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password ?? $user->password,
            'biography' => $request->biography,
        ];

        $icon = request()->file('icon');

        if ($icon instanceof UploadedFile) {
            $data['icon'] = DB::raw('0x'.bin2hex(file_get_contents($icon->getRealPath())));
            $data['icon_mime_type'] = $icon->getMimeType();
        }

        $user->update($data);

        if ($originalMail !== $request->email) {
            Notification::route('mail', $originalMail)
                ->notify(new EmailChanged($user, $originalMail));
        }

        return redirect()->route('profile.edit')->with('success', 'Profile updated!');
    }

    public function removeicon(User $user)
    {
        Gate::authorize('update', $user);

        $user->update(['icon' => DB::raw('CAST(NULL AS VARBINARY(MAX))'), 'icon_mime_type' => null]);

        return redirect()->route('profile.edit')->withInput()->with('success', 'Icon removed!');
    }
}
