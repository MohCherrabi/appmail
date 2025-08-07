<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    use HasFactory;

    protected $fillable = [
        'rpt',
        'app_password',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
