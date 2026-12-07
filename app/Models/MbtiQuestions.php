<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MbtiQuestions extends Model
{
    protected $table = 'mbti_questions';

    protected $fillable = [
        'question',
        'dimension',
        'description',
        'image'
    ];
}
