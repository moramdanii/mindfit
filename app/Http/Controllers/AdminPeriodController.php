<?php

namespace App\Http\Controllers;

use App\Models\PeriodLog;
use App\Models\PeriodHealthTip;
use App\Models\User;
use Illuminate\Http\Request;

class AdminPeriodController extends Controller
{
    /**
     * Statistik semua user period tracking
     */
    public function index()
    {
        $totalLogs = PeriodLog::count();
        $activeUsers = PeriodLog::distinct('user_id')->count('user_id');
        $ongoingPeriods = PeriodLog::whereNull('end_date')->count();
        
        $recentLogs = PeriodLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.period.index', compact(
            'totalLogs',
            'activeUsers',
            'ongoingPeriods',
            'recentLogs'
        ));
    }

    /**
     * Lihat detail periode user tertentu
     */
    public function show($userId)
    {
        $user = User::findOrFail($userId);
        
        $periods = PeriodLog::where('user_id', $userId)
            ->orderBy('start_date', 'desc')
            ->get();

        $prediction = PeriodLog::predictNextPeriod($userId);
        $ongoing = PeriodLog::getOngoingPeriod($userId);

        return view('admin.period.show', compact('user', 'periods', 'prediction', 'ongoing'));
    }

    // ========== TIPS MANAGEMENT ==========

    /**
     * Daftar semua tips kesehatan
     */
    public function tipsIndex()
    {
        $tips = PeriodHealthTip::orderBy('category')->orderBy('order')->get();
        
        return view('admin.period.tips.index', compact('tips'));
    }

    /**
     * Form tambah tips
     */
    public function tipsCreate()
    {
        return view('admin.period.tips.create');
    }

    /**
     * Simpan tips baru
     */
    public function tipsStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:umum,sebelum_periode,saat_periode,setelah_periode,telat_periode,nyeri_haid,makanan,olahraga',
            'description' => 'required|string',
            'is_active' => 'boolean',
            'order' => 'integer|min:0'
        ]);

        PeriodHealthTip::create($validated);

        return redirect()->route('admin.period.tips.index')
            ->with('success', 'Tips kesehatan berhasil ditambahkan.');
    }

    /**
     * Form edit tips
     */
    public function tipsEdit($id)
    {
        $tip = PeriodHealthTip::findOrFail($id);
        
        return view('admin.period.tips.edit', compact('tip'));
    }

    /**
     * Update tips
     */
    public function tipsUpdate(Request $request, $id)
    {
        $tip = PeriodHealthTip::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:umum,sebelum_periode,saat_periode,setelah_periode,telat_periode,nyeri_haid,makanan,olahraga',
            'description' => 'required|string',
            'is_active' => 'boolean',
            'order' => 'integer|min:0'
        ]);

        $tip->update($validated);

        return redirect()->route('admin.period.tips.index')
            ->with('success', 'Tips kesehatan berhasil diperbarui.');
    }

    /**
     * Hapus tips
     */
    public function tipsDestroy($id)
    {
        $tip = PeriodHealthTip::findOrFail($id);
        $tip->delete();

        return redirect()->route('admin.period.tips.index')
            ->with('success', 'Tips kesehatan berhasil dihapus.');
    }

    /**
     * Toggle status aktif tips
     */
    public function tipsToggle($id)
    {
        $tip = PeriodHealthTip::findOrFail($id);
        $tip->is_active = !$tip->is_active;
        $tip->save();

        return redirect()->route('admin.period.tips.index')
            ->with('success', 'Status tips berhasil diubah.');
    }
}
