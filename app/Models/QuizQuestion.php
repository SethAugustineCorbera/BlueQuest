<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuizQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'difficulty',
        'question',
        'image',
        'question_type',
        'answer',
        'correct',
        'answers',
        'correct_index',
        'order',
    ];

    protected $casts = [
        'correct' => 'boolean',
        'answers' => 'array',
        'order' => 'integer',
        'correct_index' => 'integer',
    ];
}
