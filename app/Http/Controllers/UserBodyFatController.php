<?php

namespace App\Http\Controllers;

use App\Models\BodyFatTest;
use App\Models\BodyFatCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserBodyFatController extends Controller
{
    /**
     * Tampilkan form test body fat
     */
    public function index()
    {
        $user = Auth::user();
        return view('user.bodyfat.index', compact('user'));
    }

    /**
     * Proses test body fat dan simpan hasilnya
     */
    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Validasi token
        if ($user->free_tokens < 1) {
            return back()->with('error', 'Token Anda tidak mencukupi! Silakan beli token terlebih dahulu.');
        }

        // Validasi input
        $validated = $request->validate([
            'weight' => 'required|numeric|min:20|max:300',
            'height' => 'required|numeric|min:100|max:250',
            'age' => 'required|integer|min:10|max:120',
        ], [
            'weight.required' => 'Berat badan wajib diisi',
            'weight.min' => 'Berat badan minimal 20 kg',
            'weight.max' => 'Berat badan maksimal 300 kg',
            'height.required' => 'Tinggi badan wajib diisi',
            'height.min' => 'Tinggi badan minimal 100 cm',
            'height.max' => 'Tinggi badan maksimal 250 cm',
            'age.required' => 'Usia wajib diisi',
            'age.min' => 'Usia minimal 10 tahun',
            'age.max' => 'Usia maksimal 120 tahun',
        ]);

        // Hitung BMI
        $bmi = BodyFatTest::calculateBMI($validated['weight'], $validated['height']);

        // Hitung Body Fat Percentage
        $bodyFatPercentage = BodyFatTest::calculateBodyFat($bmi, $validated['age'], $user->gender);

        // Dapatkan kategori dari master data
        $categoryData = BodyFatCategory::getCategoryByPercentage($bodyFatPercentage, $user->gender);

        if (!$categoryData) {
            return back()->with('error', 'Kategori tidak ditemukan. Silakan hubungi admin.');
        }

        // Simpan hasil test
        $bodyFatTest = BodyFatTest::create([
            'user_id' => $user->id,
            'category_id' => $categoryData->id,
            'weight' => $validated['weight'],
            'height' => $validated['height'],
            'age' => $validated['age'],
            'bmi' => $bmi,
            'body_fat_percentage' => $bodyFatPercentage,
            'category' => $categoryData->name,
            'exercise_recommendation' => $categoryData->exercise_recommendation,
            'nutrition_recommendation' => $categoryData->nutrition_recommendation,
            'tokens_used' => 1,
        ]);

        // Kurangi token user
        $user->decrement('free_tokens', 1);

        // Redirect ke halaman hasil
        return redirect()->route('user.bodyfat.result', $bodyFatTest->id)
            ->with('success', 'Test Body Fat berhasil! Token tersisa: ' . $user->fresh()->free_tokens);
    }

    /**
     * Tampilkan hasil test body fat
     */
    public function result($id)
    {
        $bodyFatTest = BodyFatTest::with('user')->findOrFail($id);

        // Pastikan user hanya bisa melihat hasil testnya sendiri
        if ($bodyFatTest->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('user.bodyfat.result', compact('bodyFatTest'));
    }
}
