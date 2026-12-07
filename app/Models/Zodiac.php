<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zodiac extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'symbol',
        'start_month',
        'start_day',
        'end_month',
        'end_day',
        'element',
        'description',
        'characteristics',
        'strengths',
        'weaknesses',
        'lucky_color',
        'lucky_number',
        'image',
    ];

    /**
     * Get zodiac by birth date
     */
    public static function getByBirthDate($month, $day)
    {
        // Get all zodiacs
        $zodiacs = self::all();

        foreach ($zodiacs as $zodiac) {
            // Check if date is in range
            if (self::isDateInRange($month, $day, $zodiac->start_month, $zodiac->start_day, $zodiac->end_month, $zodiac->end_day)) {
                return $zodiac;
            }
        }

        return null;
    }

    /**
     * Check if a date is within zodiac range
     */
    private static function isDateInRange($month, $day, $startMonth, $startDay, $endMonth, $endDay)
    {
        $checkDate = ($month * 100) + $day;
        $startDate = ($startMonth * 100) + $startDay;
        $endDate = ($endMonth * 100) + $endDay;

        if ($startDate <= $endDate) {
            return $checkDate >= $startDate && $checkDate <= $endDate;
        }

        return $checkDate >= $startDate || $checkDate <= $endDate;
    }
}
