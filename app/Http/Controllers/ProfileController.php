<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role === 'admin') {
            return view('admin.profile.index', compact('user'));
        }

        return view('user.profile.index', compact('user'));
    }

    public function updateImage(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'image.required' => 'Pilih gambar terlebih dahulu',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'image.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        // Hapus gambar lama jika ada
        if ($user->image && Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
        }

        // Simpan gambar baru
        $imagePath = $request->file('image')->store('profile-images', 'public');
        $user->update(['image' => $imagePath]);

        $redirectRoute = $user->role === 'admin' ? 'admin.profile' : 'user.profile';

        return redirect()->route($redirectRoute)
            ->with('success', 'Foto profil berhasil diperbarui!');
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'gender' => 'required|in:M,F',
            'birthdate' => 'required|date|before:today',
        ], [
            'name.required' => 'Nama lengkap wajib diisi',
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah digunakan',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'gender.required' => 'Gender wajib dipilih',
            'birthdate.required' => 'Tanggal lahir wajib diisi',
            'birthdate.before' => 'Tanggal lahir tidak valid',
        ]);

        $user->update($validated);

        $redirectRoute = $user->role === 'admin' ? 'admin.profile' : 'user.profile';

        return redirect()->route($redirectRoute)
            ->with('success', 'Profile berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi',
            'password.required' => 'Password baru wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah']);
        }

        $user->update([
            'password' => Hash::make($validated['password'])
        ]);

        $redirectRoute = $user->role === 'admin' ? 'admin.profile' : 'user.profile';

        return redirect()->route($redirectRoute)
            ->with('success', 'Password berhasil diperbarui!');
    }
}
