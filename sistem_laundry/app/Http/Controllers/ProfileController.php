<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $pelanggan = Schema::hasTable('pelanggan')
            ? Pelanggan::where('user_id', $user->id)->first()
            : null;

        return view('profile.edit', [
            'user'      => $user,
            'pelanggan' => $pelanggan,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $user->fill([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if (Schema::hasTable('pelanggan') && $user->role !== 'admin') {
            $pelanggan = Pelanggan::where('user_id', $user->id)->first();
            $telepon = trim((string) ($validated['telepon'] ?? ''));

            if ($pelanggan) {
                $pelanggan->nama = $user->name;
                if ($telepon !== '') {
                    $pelanggan->telepon = $telepon;
                }
                if (array_key_exists('alamat', $validated)) {
                    $pelanggan->alamat = $validated['alamat'];
                }
                $pelanggan->save();
            } elseif ($telepon !== '') {
                Pelanggan::create([
                    'user_id' => $user->id,
                    'nama'    => $user->name,
                    'telepon' => $telepon,
                    'alamat'  => $validated['alamat'] ?? null,
                ]);
            }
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

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
