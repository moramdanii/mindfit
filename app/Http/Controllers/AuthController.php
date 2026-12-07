<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'gender' => 'required|in:M,F',
            'birthdate' => 'required|date|before:today',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'required|accepted',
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
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'terms.required' => 'Anda harus menyetujui syarat dan ketentuan',
            'terms.accepted' => 'Anda harus menyetujui syarat dan ketentuan',
        ]);


        $verificationToken = Str::random(64);


        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'gender' => $validated['gender'],
            'birthdate' => $validated['birthdate'],
            'free_tokens' => 3,
            'email_verified' => false,
            'verification_token' => $verificationToken,
        ]);

        // Kirim email verifikasi
        try {
            Mail::send('emails.verify', ['token' => $verificationToken, 'user' => $user], function($message) use ($user) {
                $message->to($user->email);
                $message->subject('Verifikasi Email MindFit');
            });

            return redirect()->route('login')
                ->with('success', 'Registrasi berhasil! Silakan cek email Anda untuk verifikasi akun. Anda mendapat 3 token gratis!');
        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('Email verification failed: ' . $e->getMessage());

            return redirect()->route('login')
                ->with('warning', 'Registrasi berhasil! Silakan login. (Email verifikasi gagal dikirim: ' . $e->getMessage() . ')');
        }
    }

    public function verifyEmail($token)
    {
        $user = User::where('verification_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Token verifikasi tidak valid');
        }

        $user->email_verified = true;
        $user->email_verified_at = now();
        $user->verification_token = null;
        $user->save();

        return redirect()->route('login')
            ->with('success', 'Email berhasil diverifikasi! Silakan login.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        // Coba login dengan username
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();


            if (!$user->email_verified_at) {

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'username' => 'Email Anda belum diverifikasi. Silakan cek inbox email Anda untuk link verifikasi.',
                ])->onlyInput('username')
                  ->with('error', 'Akun belum diverifikasi! Cek email Anda untuk melakukan verifikasi.');
            }


            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
            } else {
                return redirect()->route('user.dashboard')
                    ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
            }
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah logout.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function forgotPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.exists' => 'Email tidak terdaftar',
        ]);

        $user = User::where('email', $validated['email'])->first();
        PasswordReset::cleanupExpired();

        // Anti-spam: if a reset was requested recently, ask user to check inbox/spam
        $existingReset = PasswordReset::where('email', $user->email)->first();
        if (
            $existingReset &&
            $existingReset->created_at &&
            $existingReset->created_at->gt(now()->subMinutes(5)) &&
            !$existingReset->isExpired()
        ) {
            return back()->with(
                'info',
                'Link reset password sudah dikirim beberapa menit lalu. Silakan cek inbox / spam. Anda bisa request ulang setelah 5 menit.'
            );
        }


        $shortCode = PasswordReset::generateCode();
        $resetToken = Str::random(64);


        // Table password_reset_tokens uses email as PRIMARY KEY.
        // If user requests reset again, update the existing row instead of inserting.
        PasswordReset::updateOrCreate(
            ['email' => $user->email],
            [
                'token' => $resetToken,
                'code' => $shortCode,
                'created_at' => now(),
                'expires_at' => now()->addMinutes(5),
            ]
        );


        try {

            $resetUrl = route('password.reset', $shortCode);

            Mail::send('emails.reset-password', [
                'token' => $shortCode,
                'user' => $user,
                'resetUrl' => $resetUrl
            ], function($message) use ($user) {
                $message->to($user->email);
                $message->subject('Reset Password MindFit');
            });

            return back()->with('success', 'Link reset password telah dikirim. Silakan cek inbox / spam. Link berlaku 5 menit.');
        } catch (\Exception $e) {

            Log::error('Password reset email failed: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return back()->with('error', 'Gagal mengirim email. Silakan coba lagi. Error: ' . $e->getMessage());
        }
    }

    public function showResetPassword($code)
    {
        // Cari berdasarkan short code
        $passwordReset = PasswordReset::where('code', $code)->first();

        if (!$passwordReset) {
            return redirect()->route('login')
                ->with('error', 'Link reset password tidak valid');
        }

        // Cek apakah sudah expired
        if ($passwordReset->isExpired()) {
            $passwordReset->delete();
            return redirect()->route('login')
                ->with('error', 'Link reset password sudah kadaluarsa (5 menit). Silakan request ulang.');
        }

        return view('auth.reset-password', ['token' => $code]);
    }

    public function resetPassword(Request $request, $code)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Cari berdasarkan short code
        $passwordReset = PasswordReset::where('code', $code)->first();

        if (!$passwordReset) {
            return back()->with('error', 'Link reset password tidak valid');
        }

        // Cek apakah sudah expired
        if ($passwordReset->isExpired()) {
            $passwordReset->delete();
            return back()->with('error', 'Link reset password sudah kadaluarsa (5 menit). Silakan request ulang.');
        }

        // Cari user berdasarkan email
        $user = User::where('email', $passwordReset->email)->first();

        if (!$user) {
            return back()->with('error', 'User tidak ditemukan');
        }


        $user->password = Hash::make($validated['password']);
        $user->save();

        // Hapus password reset token setelah digunakan
        $passwordReset->delete();

        PasswordReset::cleanupExpired();

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset! Silakan login dengan password baru Anda.');
    }
}
