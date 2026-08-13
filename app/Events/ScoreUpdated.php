<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\QuizLeaderboard;
use App\Models\PicwordLeaderboard;
use App\Models\CrosswordLeaderboard;
use Illuminate\Support\Facades\DB;

class ScoreUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $game;
    public $user_id;
    public $score;
    public $username;

    /**
     * Create a new event instance.
     */
    public function __construct(string $game, int $user_id, $score, string $username = '')
    {
        $this->game = $game;
        $this->user_id = $user_id;
        $this->score = $score;
        $this->username = $username;
    }

    /**
     * The channel the event should broadcast on.
     * Using a public channel named 'leaderboard'.
     */
    public function broadcastOn(): Channel
    {
        return new Channel('leaderboard');
    }

    /**
     * Broadcast event name clients listen for.
     */
    public function broadcastAs(): string
    {
        return 'LeaderboardUpdated';
    }

    /**
     * The data to broadcast with the event. Includes a fresh top-10 for the game.
     */
    public function broadcastWith(): array
    {
        $leaders = [];

        try {
            if ($this->game === 'quiz') {
                $rows = QuizLeaderboard::with('user')
                    ->select('user_id', DB::raw('SUM(score) as overall_score'))
                    ->groupBy('user_id')
                    ->orderByDesc('overall_score')
                    ->take(10)
                    ->get();
            } elseif ($this->game === 'picword') {
                $rows = PicwordLeaderboard::with('user')
                    ->select('user_id', DB::raw('SUM(score) as overall_score'))
                    ->groupBy('user_id')
                    ->orderByDesc('overall_score')
                    ->take(10)
                    ->get();
            } else {
                $rows = CrosswordLeaderboard::with('user')
                    ->select('user_id', DB::raw('SUM(score) as overall_score'))
                    ->groupBy('user_id')
                    ->orderByDesc('overall_score')
                    ->take(10)
                    ->get();
            }

            $leaders = $rows->map(function ($r) {
                return [
                    'user_id' => $r->user_id,
                    'user_name' => $r->user ? ($r->user->username ?? ($r->user->name ?? 'Unknown')) : 'Unknown',
                    'overall_score' => $r->overall_score,
                ];
            })->toArray();
        } catch (\Throwable $e) {
            logger()->warning('ScoreUpdated:broadcastWith failed', ['error' => $e->getMessage()]);
            $leaders = [];
        }

        return [
            'game' => $this->game,
            'user_id' => $this->user_id,
            'username' => $this->username,
            'score' => $this->score,
            'leaders' => $leaders,
        ];
    }
}
