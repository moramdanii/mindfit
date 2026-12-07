<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserTestimonialController extends Controller
{
    /**
     * Show form to create or edit testimonial
     */
    public function index()
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();
        /** @var \App\Models\User $user */
        $user = $authUser->fresh();
        $testimonial = $user->testimonial;

        return view('user.testimonial.index', compact('user', 'testimonial'));
    }

    /**
     * Store or update user testimonial
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'message' => 'required|string|min:10|max:500',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'message.required' => 'Pesan testimonial wajib diisi',
            'message.min' => 'Pesan minimal 10 karakter',
            'message.max' => 'Pesan maksimal 500 karakter',
            'rating.required' => 'Rating wajib dipilih',
        ]);

        // Tangani upload gambar atau gunakan gambar profil
        if ($request->hasFile('image')) {
            // Hapus gambar testimonial lama jika ada
            if ($user->testimonial && $user->testimonial->image && $user->testimonial->image !== $user->profile_image) {
                Storage::disk('public')->delete($user->testimonial->image);
            }
            $validated['image'] = $request->file('image')->store('testimonials', 'public');
        } else {
            // Gunakan gambar testimonial yang ada atau gambar profil
            $validated['image'] = $user->testimonial->image ?? $user->profile_image;
        }

        // Cek apakah user sudah memiliki testimonial
        $testimonial = $user->testimonial;

        if ($testimonial) {
            // Update existing testimonial
            // Reset approval status when edited
            $validated['is_approved'] = false;
            $validated['approved_at'] = null;
            $validated['approved_by'] = null;

            $testimonial->update($validated);
            $message = 'Testimonial berhasil diperbarui. Menunggu persetujuan admin.';
        } else {
            // Create new testimonial
            $validated['user_id'] = $user->id;
            $validated['name'] = $user->name;
            $validated['email'] = $user->email;
            $validated['is_approved'] = false; // Need admin approval

            Testimonial::create($validated);
            $message = 'Testimonial berhasil dikirim. Menunggu persetujuan admin.';
        }

        return redirect()->route('user.testimonial.index')
            ->with('success', $message);
    }

    /**
     * Delete user testimonial
     */
    public function destroy()
    {
        $user = Auth::user();
        $testimonial = $user->testimonial;

        if ($testimonial) {
            // No need to delete image since it's using user profile image
            $testimonial->delete();

            return redirect()->route('user.testimonial.index')
                ->with('success', 'Testimonial berhasil dihapus.');
        }

        return redirect()->route('user.testimonial.index')
            ->with('error', 'Testimonial tidak ditemukan.');
    }
}
