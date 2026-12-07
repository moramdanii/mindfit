<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'feature_type',
        'title',
        'input_data',
        'result_data',
        'tokens_used',
    ];

    protected $casts = [
        'input_data' => 'array',
        'result_data' => 'array',
    ];

    /**
     * Get the user that owns the history.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
