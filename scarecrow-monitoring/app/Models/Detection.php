<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detection extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'event',
        'servo_angle',
        'detected_at',
    ];

    protected $casts = [
        'detected_at' => 'datetime',
        'servo_angle' => 'integer',
    ];
}
