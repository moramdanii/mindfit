<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BodyFatCategory extends Model
{
    protected $fillable = [
        'name',
        'gender',
        'min_percentage',
        'max_percentage',
        'exercise_recommendation',
        'nutrition_recommendation',
        'description',
        'order',
    ];

    protected $casts = [
        'min_percentage' => 'decimal:2',
        'max_percentage' => 'decimal:2',
    ];

    /**
     * Dapatkan kategori berdasarkan body fat percentage dan gender
     */
    public static function getCategoryByPercentage($bodyFatPercentage, $gender)
    {
        return self::where('gender', $gender)
            ->where('min_percentage', '<=', $bodyFatPercentage)
            ->where(function($query) use ($bodyFatPercentage) {
                $query->whereNull('max_percentage')
                      ->orWhere('max_percentage', '>=', $bodyFatPercentage);
            })
            ->orderBy('order')
            ->first();
    }

    /**
     * Scope untuk filter by gender
     */
    public function scopeGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }

    /**
     * Scope untuk ordering
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('min_percentage');
    }
}
