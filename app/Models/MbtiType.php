<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MbtiType extends Model
{
    protected $table = 'mbti_types';

    protected $fillable = [
        'type',
        'name',
        'tagline',
        'description',
        'strengths',
        'weaknesses',
        'recommended_careers',
        'img',
        'letter_meanings',
    ];

    protected $casts = [
        'letter_meanings' => 'array',
    ];
}
