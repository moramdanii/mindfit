<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.user.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'gender' => 'required|in:M,F',
            'birthdate' => 'required|date|before:today',
            'role' => 'required|in:user,admin',
            'free_tokens' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required' => 'Nama lengkap wajib diisi',
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah digunakan',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'gender.required' => 'Gender wajib dipilih',
            'birthdate.required' => 'Tanggal lahir wajib diisi',
            'birthdate.before' => 'Tanggal lahir harus sebelum hari ini',
            'role.required' => 'Role wajib dipilih',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus JPG, JPEG, atau PNG',
            'image.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        // Hash password
        $validated['password'] = Hash::make($validated['password']);

        // Tangani upload gambar
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('profile-images', 'public');
            $validated['image'] = $imagePath;
        }

        // Cek apakah auto verify diaktifkan
        $autoVerify = $request->has('auto_verify');

        if ($autoVerify) {
            // Auto verifikasi user tanpa mengirim email
            $validated['email_verified'] = true;
            $validated['email_verified_at'] = now();
            $validated['verification_token'] = null;

            // Create user
            $user = User::create($validated);

            return redirect()->route('admin.user.index')
                ->with('success', 'User berhasil ditambahkan dan otomatis terverifikasi!');
        } else {
            // Generate verification token and send email
            $verificationToken = Str::random(64);
            $validated['verification_token'] = $verificationToken;
            $validated['email_verified'] = false;

            // Buat user
            $user = User::create($validated);

            // Kirim email verifikasi
            try {
                Mail::send('emails.verify', ['token' => $verificationToken, 'user' => $user], function($message) use ($user) {
                    $message->to($user->email);
                    $message->subject('Verifikasi Email MindFit');
                });

                return redirect()->route('admin.user.index')
                    ->with('success', 'User berhasil ditambahkan! Email verifikasi telah dikirim ke ' . $user->email);
            } catch (\Exception $e) {
                Log::error('Email verification failed for admin-created user: ' . $e->getMessage());

                return redirect()->route('admin.user.index')
                    ->with('warning', 'User berhasil ditambahkan, tetapi email verifikasi gagal dikirim. Error: ' . $e->getMessage());
            }
        }
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        return view('admin.user.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'gender' => 'required|in:M,F',
            'birthdate' => 'required|date|before:today',
            'role' => 'required|in:user,admin',
            'free_tokens' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required' => 'Nama lengkap wajib diisi',
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah digunakan',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'gender.required' => 'Gender wajib dipilih',
            'birthdate.required' => 'Tanggal lahir wajib diisi',
            'birthdate.before' => 'Tanggal lahir harus sebelum hari ini',
            'role.required' => 'Role wajib dipilih',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus JPG, JPEG, atau PNG',
            'image.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        // Tangani upload gambar
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($user->image) {
                Storage::disk('public')->delete($user->image);
            }

            $imagePath = $request->file('image')->store('profile-images', 'public');
            $validated['image'] = $imagePath;
        }

        // Admin can mark email as verified (skip email verification)
        // Note: UI status and login checks use email_verified_at.
        $autoVerify = $request->has('auto_verify');
        if ($autoVerify) {
            $validated['email_verified'] = true;
            $validated['email_verified_at'] = $user->email_verified_at ?? now();
            $validated['verification_token'] = null;
        } else {
            // If admin explicitly unchecks verification, mark user as unverified.
            // We regenerate token but do not send any email here.
            $validated['email_verified'] = false;
            $validated['email_verified_at'] = null;
            $validated['verification_token'] = Str::random(64);
        }

        // Update user
        $user->update($validated);

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil diperbarui!');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // Delete image if exists
        if ($user->image) {
            Storage::disk('public')->delete($user->image);
        }

        $user->delete();

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil dihapus!');
    }
}
