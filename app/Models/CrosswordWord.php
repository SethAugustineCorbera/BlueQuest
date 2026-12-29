<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CrosswordWord extends Model
{
    use HasFactory;

    protected $fillable = [
        'difficulty',
        'words',
        'grid_size',
        'time_limit',
    ];

    protected $casts = [
        'words' => 'array',
        'grid_size' => 'integer',
        'time_limit' => 'integer',
    ];
}
