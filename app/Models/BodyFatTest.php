<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BodyFatTest extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'weight',
        'height',
        'age',
        'bmi',
        'body_fat_percentage',
        'category',
        'exercise_recommendation',
        'nutrition_recommendation',
        'tokens_used',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
        'bmi' => 'decimal:2',
        'body_fat_percentage' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship dengan User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hitung BMI
     */
    public static function calculateBMI($weight, $height): float
    {
        $heightInMeters = $height / 100;
        return round($weight / ($heightInMeters * $heightInMeters), 2);
    }

    /**
     * Hitung Body Fat Percentage
     */
    public static function calculateBodyFat($bmi, $age, $gender): float
    {
        if ($gender === 'M') {
            // Rumus Pria: (1.20 x IMT) + (0.23 x USIA) - 10.8 - 5.4
            return round((1.20 * $bmi) + (0.23 * $age) - 10.8 - 5.4, 2);
        } else {
            // Rumus Wanita: (1.20 x IMT) + (0.23 x USIA) - 5.4
            return round((1.20 * $bmi) + (0.23 * $age) - 5.4, 2);
        }
    }

    /**
     * Relationship dengan BodyFatCategory
     */
    public function category()
    {
        return $this->belongsTo(BodyFatCategory::class, 'category_id');
    }
}
