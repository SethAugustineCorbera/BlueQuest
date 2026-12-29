<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'username', 
        'birth', 
        'bio', 
        'image'
    ];

    protected $casts = [
        'achievements' => 'array', // automatically casts JSON to array
        'birth' => 'date',
    ];

    // Relationship back to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
