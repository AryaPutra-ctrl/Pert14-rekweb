<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Models\AdminProfile;
use App\Models\User;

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
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Simpan profil admin yang diedit langsung dari halaman About.
     */
    public function updateAbout(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'nama_lengkap'     => ['required', 'string', 'max:255'],
            'nim'              => ['required', 'string', 'max:30'],
            'prodi'            => ['required', 'string', 'max:255'],
            'tempat_tgl_lahir' => ['required', 'string', 'max:255'],
            'no_telp'          => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'kelas'            => ['required', 'string', 'max:50'],
            'fakultas'         => ['required', 'string', 'max:255'],
            'foto'             => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto'       => ['nullable', 'boolean'],
        ], [
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
            'no_telp.regex' => 'No. telp hanya boleh berisi angka, spasi, + dan -.',
        ]);

        $user->update(['name' => $data['name'], 'email' => $data['email']]);

        $profile = AdminProfile::firstOrNew(['user_id' => $user->id]);
        $profile->fill(collect($data)->except(['name', 'email', 'foto', 'hapus_foto'])->all());

        // Foto: ganti dengan file baru, atau hapus jika dicentang
        if ($request->hasFile('foto')) {
            if ($profile->foto) {
                Storage::disk('public')->delete($profile->foto);
            }
            $profile->foto = $request->file('foto')->store('admin', 'public');
        } elseif ($request->boolean('hapus_foto') && $profile->foto) {
            Storage::disk('public')->delete($profile->foto);
            $profile->foto = null;
        }

        $profile->save();

        return Redirect::route('about-admin')->with('status', 'profile-updated');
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
