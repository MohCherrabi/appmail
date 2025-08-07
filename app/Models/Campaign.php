<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'from_name',
        'from_email',
        'reply_to',
        'daily_per_minute',
        'data',
        'subject',
        'content',
        'message_type',
        'file1',
        'file2',
        'file3',
        'status',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'daily_per_minute' => 'integer',
    ];
}
