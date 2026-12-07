<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodHealthTip extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    /**
     * Scope untuk tips yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk filter berdasarkan kategori
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Ambil tips random berdasarkan kategori
     */
    public static function getRandomTip($category = null)
    {
        $query = self::active()->orderBy('order');
        
        if ($category) {
            $query->where('category', $category);
        }
        
        return $query->inRandomOrder()->first();
    }

    /**
     * Ambil tips berdasarkan kondisi user
     */
    public static function getTipsForUser($userId)
    {
        $latestPeriod = PeriodLog::where('user_id', $userId)
            ->orderBy('start_date', 'desc')
            ->first();

        if (!$latestPeriod) {
            return self::active()->byCategory('umum')->orderBy('order')->get();
        }

        // Cek apakah sedang haid
        $isOngoing = $latestPeriod->end_date === null;
        if ($isOngoing) {
            return self::active()->byCategory('saat_periode')->orderBy('order')->get();
        }

        // Cek apakah telat haid (lebih dari 35 hari)
        $daysSinceLastPeriod = now()->diffInDays($latestPeriod->start_date);
        if ($daysSinceLastPeriod > 35) {
            return self::active()->byCategory('telat_periode')->orderBy('order')->get();
        }

        // Tips prediksi periode berikutnya
        $prediction = PeriodLog::predictNextPeriod($userId);
        if ($prediction) {
            $daysUntilNext = now()->diffInDays($prediction['next_period_date'], false);
            
            // 0-3 hari sebelum periode
            if ($daysUntilNext >= -3 && $daysUntilNext <= 0) {
                return self::active()->byCategory('sebelum_periode')->orderBy('order')->get();
            }
        }

        return self::active()->byCategory('umum')->orderBy('order')->get();
    }
}
