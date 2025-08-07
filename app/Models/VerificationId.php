<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerificationId extends Model
{
    use HasFactory;

    protected $fillable = [
        'verification_id',
        'email',
        'name',
        'is_used',
        'used_at'
    ];

    protected $casts = [
        'is_used' => 'boolean',
        'used_at' => 'datetime',
    ];

    /**
     * Check if verification ID is valid and not used
     */
    public static function isValid($verificationId)
    {
        return self::where('verification_id', $verificationId)
                   ->where('is_used', false)
                   ->exists();
    }

    /**
     * Mark verification ID as used
     */
    public static function markAsUsed($verificationId, $email = null, $name = null)
    {
        return self::where('verification_id', $verificationId)
                   ->update([
                       'is_used' => true,
                       'used_at' => now(),
                       'email' => $email,
                       'name' => $name
                   ]);
    }
}
