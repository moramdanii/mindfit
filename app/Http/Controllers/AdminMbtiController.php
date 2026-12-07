<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MbtiQuestions;
use Illuminate\Http\Request;

class AdminMbtiController extends Controller
{
     /**
     * Menampilkan semua data
     */
    public function index()
    {
        $questions = MbtiQuestions::latest()->get();
        return view('admin.mbti.index', compact('questions'));
    }

    /**
     * Form tambah data
     */
    public function create()
    {
        return view('admin.mbti.create');
    }

    /**
     * Simpan data baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'question'  => 'required',
            'dimension' => 'required|in:EI,SN,TF,JP',
            'direction' => 'required|in:positive,negative',
        ]);

        MbtiQuestions::create($request->all());

        return redirect()->route('admin.mbti-questions.index')
                         ->with('success', 'Pertanyaan berhasil ditambahkan');
    }

    /**
     * Form edit
     */
    public function edit(MbtiQuestions $mbtiQuestion)
    {
        return view('admin.mbti.edit', compact('mbtiQuestion'));
    }

    /**
     * Update data
     */
    public function update(Request $request, MbtiQuestions $mbtiQuestion)
    {
        $request->validate([
            'question'  => 'required',
            'dimension' => 'required|in:EI,SN,TF,JP',
            'direction' => 'required|in:positive,negative',
        ]);

        $mbtiQuestion->update($request->all());

        return redirect()->route('admin.mbti-questions.index')
                         ->with('success', 'Pertanyaan berhasil diperbarui');
    }

    /**
     * Hapus data
     */
    public function destroy(MbtiQuestions $mbtiQuestion)
    {
        $mbtiQuestion->delete();

        return redirect()->route('admin.mbti-questions.index')
                         ->with('success', 'Pertanyaan berhasil dihapus');
    }

    /**
     * Show test results
     */
    public function results()
    {
        $results = \App\Models\MbtiResult::with(['user', 'mbtiType'])
            ->latest()
            ->get();

        return view('admin.mbti.results', compact('results'));
    }

    /**
     * Show detail result for AJAX
     */
    public function resultDetail($id)
    {
        $result = \App\Models\MbtiResult::with(['user', 'mbtiType'])
            ->findOrFail($id);

        $mbtiType = $result->mbtiType;

        return view('admin.mbti.show', compact('result', 'mbtiType'));
    }
}
