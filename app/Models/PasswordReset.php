<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PasswordReset extends Model
{
    protected $table = 'password_reset_tokens';

    public $timestamps = false;

    protected $primaryKey = 'email';

    public $incrementing = false;

    protected $fillable = [
        'email',
        'token',
        'code',
        'created_at',
        'expires_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Generate unique short code (8 characters)
     */
    public static function generateCode(): string
    {
        do {

            $code = strtoupper(Str::random(8));
        } while (self::where('code', $code)->exists());

        return $code;
    }

    /**
     * Check if token is expired (valid 5 menit)
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Cleanup expired tokens
     */
    public static function cleanupExpired(): void
    {
        self::where('expires_at', '<', now())->delete();
    }
}
