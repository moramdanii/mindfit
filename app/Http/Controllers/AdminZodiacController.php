<?php

namespace App\Http\Controllers;

use App\Models\Zodiac;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminZodiacController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $zodiacs = Zodiac::orderBy('start_month')->orderBy('start_day')->get();
        return view('admin.zodiac.index', compact('zodiacs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.zodiac.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:10',
            'start_month' => 'required|integer|min:1|max:12',
            'start_day' => 'required|integer|min:1|max:31',
            'end_month' => 'required|integer|min:1|max:12',
            'end_day' => 'required|integer|min:1|max:31',
            'element' => 'required|string|max:50',
            'description' => 'required|string',
            'characteristics' => 'required|string',
            'strengths' => 'required|string',
            'weaknesses' => 'required|string',
            'lucky_color' => 'required|string|max:50',
            'lucky_number' => 'required|string|max:50',
        ], [
            'name.required' => 'Nama zodiac wajib diisi',
            'symbol.required' => 'Symbol wajib diisi',
            'start_month.required' => 'Bulan mulai wajib diisi',
            'start_day.required' => 'Tanggal mulai wajib diisi',
            'end_month.required' => 'Bulan akhir wajib diisi',
            'end_day.required' => 'Tanggal akhir wajib diisi',
            'element.required' => 'Element wajib diisi',
            'description.required' => 'Description wajib diisi',
            'characteristics.required' => 'Characteristics wajib diisi',
            'strengths.required' => 'Strengths wajib diisi',
            'weaknesses.required' => 'Weaknesses wajib diisi',
            'lucky_color.required' => 'Lucky color wajib diisi',
            'lucky_number.required' => 'Lucky number wajib diisi',
        ]);

        Zodiac::create($validated);

        return redirect()->route('admin.zodiac.index')
            ->with('success', 'Zodiac berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Zodiac $zodiac)
    {
        return view('admin.zodiac.show', compact('zodiac'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Zodiac $zodiac)
    {
        return view('admin.zodiac.edit', compact('zodiac'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Zodiac $zodiac)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:10',
            'start_month' => 'required|integer|min:1|max:12',
            'start_day' => 'required|integer|min:1|max:31',
            'end_month' => 'required|integer|min:1|max:12',
            'end_day' => 'required|integer|min:1|max:31',
            'element' => 'required|string|max:50',
            'description' => 'required|string',
            'characteristics' => 'required|string',
            'strengths' => 'required|string',
            'weaknesses' => 'required|string',
            'lucky_color' => 'required|string|max:50',
            'lucky_number' => 'required|string|max:50',
        ], [
            'name.required' => 'Nama zodiac wajib diisi',
            'symbol.required' => 'Symbol wajib diisi',
            'start_month.required' => 'Bulan mulai wajib diisi',
            'start_day.required' => 'Tanggal mulai wajib diisi',
            'end_month.required' => 'Bulan akhir wajib diisi',
            'end_day.required' => 'Tanggal akhir wajib diisi',
            'element.required' => 'Element wajib diisi',
            'description.required' => 'Description wajib diisi',
            'characteristics.required' => 'Characteristics wajib diisi',
            'strengths.required' => 'Strengths wajib diisi',
            'weaknesses.required' => 'Weaknesses wajib diisi',
            'lucky_color.required' => 'Lucky color wajib diisi',
            'lucky_number.required' => 'Lucky number wajib diisi',
        ]);

        $zodiac->update($validated);

        return redirect()->route('admin.zodiac.index')
            ->with('success', 'Zodiac berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Zodiac $zodiac)
    {
        $zodiac->delete();

        return redirect()->route('admin.zodiac.index')
            ->with('success', 'Zodiac berhasil dihapus!');
    }
}
