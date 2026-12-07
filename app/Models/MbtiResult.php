<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MbtiResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',       // user yang mengikuti test
        'mbti_type_id',  // hasil type (relasi ke master)
        'type',          // tipe MBTI (ISFJ, INTJ, dll)
        'token_used',    // token yang terpakai
    ];

    /**
     * Relasi: hasil dimiliki oleh user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: hasil mengarah ke master MBTI Type
     */
    public function mbtiType()
    {
        return $this->belongsTo(MbtiType::class, 'mbti_type_id');
    }
}
