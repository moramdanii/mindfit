<?php

namespace App\Http\Controllers;

use App\Models\BodyFatTest;
use Illuminate\Http\Request;

class AdminBodyFatController extends Controller
{
    /**
     * Tampilkan daftar semua body fat tests
     */
    public function index()
    {
        $bodyFatTests = BodyFatTest::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.bodyfat.index', compact('bodyFatTests'));
    }

    /**
     * Tampilkan detail body fat test
     */
    public function show($id)
    {
        $bodyFatTest = BodyFatTest::with('user')->findOrFail($id);
        return view('admin.bodyfat.show', compact('bodyFatTest'));
    }

    /**
     * Hapus body fat test
     */
    public function destroy($id)
    {
        $bodyFatTest = BodyFatTest::findOrFail($id);
        $bodyFatTest->delete();

        return redirect()->route('admin.mbti-questions.index')
            ->with('success', 'Data body fat test berhasil dihapus!');
    }
}
