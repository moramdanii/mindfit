<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MbtiAnswers extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',      // user yang menjawab
        'question_id',  // soal MBTI
        'value',        // nilai jawaban (1–5)
        'score',        // skor hasil konversi
    ];

    /**
     * Relasi: jawaban dimiliki oleh user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: jawaban terkait ke satu soal MBTI
     */
    public function question()
    {
        return $this->belongsTo(MbtiQuestions::class, 'question_id');
    }
}
