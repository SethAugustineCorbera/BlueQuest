<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Badge extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'image'
    ];

    protected $casts = [
        'requirement_value' => 'integer',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_badges')->withPivot('unlocked_at');
    }

    /**
     * Check if a user has earned this badge
     */
    public function userHasEarned($userId)
    {
        return $this->users()->where('user_id', $userId)->exists();
    }

    /**
     * Award badge to user if not already earned
     */
    public function awardToUser($userId)
    {
        if (!$this->userHasEarned($userId)) {
            $this->users()->attach($userId, ['unlocked_at' => now()]);
            return true;
        }
        return false;
    }
}
