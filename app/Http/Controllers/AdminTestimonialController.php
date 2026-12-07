<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminTestimonialController extends Controller
{
    /**
     * Display a listing of testimonials with DataTables
     */
    public function index()
    {
        $testimonials = Testimonial::with(['user', 'approver'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.testimonial.index', compact('testimonials'));
    }

    /**
     * Show the form for creating a new testimonial
     */
    public function create()
    {
        return view('admin.testimonial.create');
    }

    /**
     * Store a newly created testimonial
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'title' => 'nullable|string|max:255',
            'message' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'Nama wajib diisi',
            'message.required' => 'Pesan testimonial wajib diisi',
            'rating.required' => 'Rating wajib dipilih',
            'rating.min' => 'Rating minimal 1 bintang',
            'rating.max' => 'Rating maksimal 5 bintang',
        ]);

        // Tangani upload gambar
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('testimonials', 'public');
        }

        // Testimonial yang dibuat admin otomatis disetujui
        $validated['user_id'] = Auth::id();
        $validated['is_approved'] = true;
        $validated['approved_at'] = now();
        $validated['approved_by'] = Auth::id();

        Testimonial::create($validated);

        return redirect()->route('admin.testimonial.index')
            ->with('success', 'Testimonial berhasil ditambahkan dan langsung disetujui.');
    }

    /**
     * Display the specified testimonial
     */
    public function show(Testimonial $testimonial)
    {
        $testimonial->load(['user', 'approver']);
        return view('admin.testimonial.show', compact('testimonial'));
    }

    /**
     * Show the form for editing the specified testimonial
     */
    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonial.edit', compact('testimonial'));
    }

    /**
     * Update the specified testimonial
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'title' => 'nullable|string|max:255',
            'message' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'Nama wajib diisi',
            'message.required' => 'Pesan testimonial wajib diisi',
            'rating.required' => 'Rating wajib dipilih',
        ]);

        // Tangani upload gambar
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($testimonial->image) {
                Storage::disk('public')->delete($testimonial->image);
            }
            $validated['image'] = $request->file('image')->store('testimonials', 'public');
        }

        $testimonial->update($validated);

        return redirect()->route('admin.testimonial.index')
            ->with('success', 'Testimonial berhasil diperbarui.');
    }

    /**
     * Remove the specified testimonial
     */
    public function destroy(Testimonial $testimonial)
    {
        // Delete image if exists
        if ($testimonial->image) {
            Storage::disk('public')->delete($testimonial->image);
        }

        $testimonial->delete();

        return redirect()->route('admin.testimonial.index')
            ->with('success', 'Testimonial berhasil dihapus.');
    }

    /**
     * Approve testimonial
     */
    public function approve(Testimonial $testimonial)
    {
        $testimonial->update([
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);

        return redirect()->route('admin.testimonial.index')
            ->with('success', 'Testimonial berhasil disetujui.');
    }

    /**
     * Reject testimonial
     */
    public function reject(Testimonial $testimonial)
    {
        $testimonial->update([
            'is_approved' => false,
            'approved_at' => null,
            'approved_by' => null,
        ]);

        return redirect()->route('admin.testimonial.index')
            ->with('success', 'Testimonial ditolak.');
    }
}
