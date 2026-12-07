<?php

namespace App\Http\Controllers;

use App\Models\PeriodLog;
use App\Models\PeriodHealthTip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserPeriodController extends Controller
{
    /**
     * Dashboard Period Tracker
     * Menampilkan prediksi periode, tips, dan ringkasan
     */
    public function index()
    {
        $user = Auth::user();

        // Cek gender
        if ($user->gender !== 'F') {
            abort(403, 'Fitur ini hanya untuk pengguna perempuan.');
        }

        // Ambil prediksi periode berikutnya
        $prediction = PeriodLog::predictNextPeriod($user->id);

        // Ambil periode yang sedang berlangsung
        $ongoingPeriod = PeriodLog::getOngoingPeriod($user->id);

        // Ambil 3 periode terakhir
        $recentPeriods = PeriodLog::where('user_id', $user->id)
            ->whereNotNull('end_date')
            ->orderBy('start_date', 'desc')
            ->take(3)
            ->get();

        // Ambil tips kesehatan sesuai kondisi user
        $tips = PeriodHealthTip::getTipsForUser($user->id);

        return view('user.period.index', compact(
            'prediction',
            'ongoingPeriod',
            'recentPeriods',
            'tips'
        ));
    }

    /**
     * Tampilkan kalender periode
     */
    public function calendar(Request $request)
    {
        $user = Auth::user();

        if ($user->gender !== 'F') {
            abort(403, 'Fitur ini hanya untuk pengguna perempuan.');
        }

        // Ambil semua period logs (bukan hanya bulan ini)
        $periods = PeriodLog::where('user_id', $user->id)
            ->orderBy('start_date', 'desc')
            ->get();

        // Ambil prediksi
        $prediction = PeriodLog::predictNextPeriod($user->id);

        return view('user.period.calendar', compact('periods', 'prediction'));
    }

    /**
     * Form tambah periode baru
     */
    public function create()
    {
        $user = Auth::user();

        if ($user->gender !== 'F') {
            abort(403, 'Fitur ini hanya untuk pengguna perempuan.');
        }

        // Cek apakah ada periode yang sedang berlangsung
        $ongoingPeriod = PeriodLog::getOngoingPeriod($user->id);

        return view('user.period.create', compact('ongoingPeriod'));
    }

    /**
     * Simpan periode baru
     */
    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->gender !== 'F') {
            abort(403, 'Fitur ini hanya untuk pengguna perempuan.');
        }

        // Cek token
        if ($user->free_tokens < 1) {
            return redirect()->back()->with('error', 'Token tidak cukup. Silakan beli token terlebih dahulu.');
        }

        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'symptoms' => 'nullable|array',
            'flow_intensity' => 'nullable|in:ringan,sedang,berat',
            'notes' => 'nullable|string|max:500'
        ]);

        // Cek apakah ada periode yang sedang berlangsung
        $ongoing = PeriodLog::getOngoingPeriod($user->id);
        if ($ongoing && !$request->end_date) {
            return redirect()->back()->with('error', 'Anda masih memiliki periode yang sedang berlangsung. Akhiri periode tersebut terlebih dahulu.');
        }

        // Hitung cycle_length dari periode sebelumnya
        $cycleLength = PeriodLog::calculateCycleLength($user->id, $validated['start_date']);

        // Buat period log
        $periodLog = new PeriodLog();
        $periodLog->user_id = $user->id;
        $periodLog->start_date = $validated['start_date'];
        $periodLog->end_date = $validated['end_date'] ?? null;
        $periodLog->cycle_length = $cycleLength;
        $periodLog->symptoms = $validated['symptoms'] ?? [];
        $periodLog->flow_intensity = $validated['flow_intensity'] ?? null;
        $periodLog->notes = $validated['notes'] ?? null;
        $periodLog->tokens_used = 1;

        // Hitung period_length jika ada end_date
        if ($periodLog->end_date) {
            $periodLog->period_length = $periodLog->calculatePeriodLength();
        }

        $periodLog->save();

        // Kurangi token user
        $user->decrement('free_tokens', 1);

        return redirect()->route('user.period.index')
            ->with('success', 'Periode berhasil ditambahkan. Token tersisa: ' . ($user->fresh()->free_tokens ?? 0));
    }

    /**
     * Update periode (akhiri periode yang sedang berlangsung)
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();

        if ($user->gender !== 'F') {
            abort(403, 'Fitur ini hanya untuk pengguna perempuan.');
        }

        $periodLog = PeriodLog::where('user_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'end_date' => 'nullable|date|after_or_equal:' . $periodLog->start_date,
            'symptoms' => 'nullable|array',
            'flow_intensity' => 'nullable|in:ringan,sedang,berat',
            'notes' => 'nullable|string|max:500'
        ]);

        if (array_key_exists('end_date', $validated) && !empty($validated['end_date'])) {
            $periodLog->end_date = $validated['end_date'];
        }

        if (array_key_exists('symptoms', $validated)) {
            $periodLog->symptoms = $validated['symptoms'] ?? [];
        }

        if (array_key_exists('flow_intensity', $validated)) {
            $periodLog->flow_intensity = $validated['flow_intensity'] ?? null;
        }

        if (array_key_exists('notes', $validated)) {
            $periodLog->notes = $validated['notes'] ?? null;
        }

        if (!empty($periodLog->end_date)) {
            $periodLog->period_length = $periodLog->calculatePeriodLength();
        }
        $periodLog->save();

        $message = !empty($validated['end_date'] ?? null)
            ? 'Periode berhasil diakhiri.'
            : 'Detail periode berhasil diperbarui.';

        return redirect()->route('user.period.index')->with('success', $message);
    }

    /**
     * Riwayat periode (tabel)
     */
    public function history()
    {
        $user = Auth::user();

        if ($user->gender !== 'F') {
            abort(403, 'Fitur ini hanya untuk pengguna perempuan.');
        }

        $periods = PeriodLog::where('user_id', $user->id)
            ->orderBy('start_date', 'desc')
            ->get();

        return view('user.period.history', compact('periods'));
    }

    /**
     * Hapus periode
     */
    public function destroy($id)
    {
        $user = Auth::user();

        if ($user->gender !== 'F') {
            abort(403, 'Fitur ini hanya untuk pengguna perempuan.');
        }

        $periodLog = PeriodLog::where('user_id', $user->id)->findOrFail($id);
        $periodLog->delete();

        // Kembalikan token (opsional)
        // $user->increment('token', 1);

        return redirect()->route('user.period.history')
            ->with('success', 'Periode berhasil dihapus.');
    }
}
