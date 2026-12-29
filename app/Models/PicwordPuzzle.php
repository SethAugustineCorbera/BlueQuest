<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PicwordPuzzle extends Model
{
    use HasFactory;

    protected $fillable = [
        'difficulty',
        'images',
        'word',
        'hints',
        'order',
    ];

    protected $casts = [
        'images' => 'array',
        'hints' => 'array',
        'order' => 'integer',
    ];
}
