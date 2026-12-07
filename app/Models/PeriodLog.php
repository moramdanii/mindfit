<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PeriodLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'start_date',
        'end_date',
        'cycle_length',
        'period_length',
        'symptoms',
        'flow_intensity',
        'notes',
        'tokens_used',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'symptoms' => 'array',
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hitung lama periode (berapa hari haid)
     */
    public function calculatePeriodLength()
    {
        if ($this->end_date) {
            return $this->start_date->diffInDays($this->end_date) + 1;
        }
        return null;
    }

    /**
     * Hitung panjang siklus berdasarkan periode sebelumnya
     */
    public static function calculateCycleLength($userId, $currentStartDate)
    {
        $previousPeriod = self::where('user_id', $userId)
            ->where('start_date', '<', $currentStartDate)
            ->orderBy('start_date', 'desc')
            ->first();

        if ($previousPeriod) {
            return Carbon::parse($previousPeriod->start_date)
                ->diffInDays(Carbon::parse($currentStartDate));
        }

        return null;
    }

    /**
     * Prediksi periode berikutnya
     */
    public static function predictNextPeriod($userId)
    {
        // Ambil 3 periode terakhir untuk rata-rata siklus
        $recentPeriods = self::where('user_id', $userId)
            ->whereNotNull('cycle_length')
            ->orderBy('start_date', 'desc')
            ->take(3)
            ->get();

        if ($recentPeriods->count() >= 2) {
            $avgCycle = $recentPeriods->avg('cycle_length');
            $lastPeriod = $recentPeriods->first();
            
            return [
                'next_period_date' => Carbon::parse($lastPeriod->start_date)->addDays($avgCycle),
                'average_cycle' => round($avgCycle, 1),
                'fertility_window_start' => Carbon::parse($lastPeriod->start_date)->addDays($avgCycle - 14 - 2),
                'fertility_window_end' => Carbon::parse($lastPeriod->start_date)->addDays($avgCycle - 14 + 2),
                'ovulation_date' => Carbon::parse($lastPeriod->start_date)->addDays($avgCycle - 14),
            ];
        }

        return null;
    }

    /**
     * Dapatkan periode yang sedang berlangsung
     */
    public static function getOngoingPeriod($userId)
    {
        return self::where('user_id', $userId)
            ->whereNull('end_date')
            ->orderBy('start_date', 'desc')
            ->first();
    }

    /**
     * Scope untuk filter berdasarkan tahun-bulan
     */
    public function scopeForMonth($query, $year, $month)
    {
        return $query->whereYear('start_date', $year)
            ->whereMonth('start_date', $month);
    }
}
