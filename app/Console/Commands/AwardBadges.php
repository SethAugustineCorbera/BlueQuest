<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Badge;
use App\Models\QuizLeaderboard;
use App\Models\PicwordLeaderboard;
use App\Models\CrosswordLeaderboard;
use Illuminate\Support\Facades\DB;

class AwardBadges extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:award-badges {--user= : Award badges for specific user ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Award badges to users based on their performance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->option('user');

        if ($userId) {
            $user = User::find($userId);
            if (!$user) {
                $this->error("User with ID {$userId} not found.");
                return;
            }
            $this->awardBadgesToUser($user);
            $this->info("Badges awarded to user {$user->username}");
        } else {
            $users = User::all();
            $this->info("Awarding badges to all users...");
            foreach ($users as $user) {
                $this->awardBadgesToUser($user);
            }
            $this->info("Badges awarded to all users");
        }
    }

    private function awardBadgesToUser($user)
    {
        // Get user's scores
        $quizScore = QuizLeaderboard::where('user_id', $user->id)->sum('score');
        $picwordScore = PicwordLeaderboard::where('user_id', $user->id)->sum('score');
        $crosswordScore = CrosswordLeaderboard::where('user_id', $user->id)->sum('score');

        // Score-based badges
        $this->checkScoreBadges($user, 'quiz_score', $quizScore);
        $this->checkScoreBadges($user, 'picword_score', $picwordScore);
        $this->checkScoreBadges($user, 'crossword_score', $crosswordScore);

        // Games completed badges
        $totalGamesPlayed = QuizLeaderboard::where('user_id', $user->id)->count() +
                           PicwordLeaderboard::where('user_id', $user->id)->count() +
                           CrosswordLeaderboard::where('user_id', $user->id)->count();

        $this->checkScoreBadges($user, 'games_completed', $totalGamesPlayed);

        // Rank badges
        $this->checkRankBadges($user);
    }

    private function checkScoreBadges($user, $badgeType, $score)
    {
        $badges = Badge::where('type', $badgeType)->get();

        foreach ($badges as $badge) {
            if ($score >= $badge->requirement_value) {
                $badge->awardToUser($user->id);
                $this->line("Awarded '{$badge->name}' to {$user->username}");
            }
        }
    }

    private function checkRankBadges($user)
    {
        // Check individual game ranks
        $games = ['quiz' => QuizLeaderboard::class, 'picword' => PicwordLeaderboard::class, 'crossword' => CrosswordLeaderboard::class];

        foreach ($games as $gameType => $model) {
            $topUser = $model::select('user_id', DB::raw('SUM(score) as total_score'))
                ->groupBy('user_id')
                ->orderByDesc('total_score')
                ->first();

            if ($topUser && $topUser->user_id == $user->id) {
                $badge = Badge::where('type', 'rank_' . $gameType)->where('requirement_value', 1)->first();
                if ($badge) {
                    $badge->awardToUser($user->id);
                    $this->line("Awarded '{$badge->name}' to {$user->username}");
                }
            }
        }

        // Check overall rank
        $quizScores = QuizLeaderboard::select('user_id', DB::raw('SUM(score) as total_score'))
            ->groupBy('user_id')
            ->pluck('total_score', 'user_id');

        $picwordScores = PicwordLeaderboard::select('user_id', DB::raw('SUM(score) as total_score'))
            ->groupBy('user_id')
            ->pluck('total_score', 'user_id');

        $crosswordScores = CrosswordLeaderboard::select('user_id', DB::raw('SUM(score) as total_score'))
            ->groupBy('user_id')
            ->pluck('total_score', 'user_id');

        $overallScores = [];
        $allUserIds = array_unique(array_merge(
            array_keys($quizScores->toArray()),
            array_keys($picwordScores->toArray()),
            array_keys($crosswordScores->toArray())
        ));

        foreach ($allUserIds as $uid) {
            $overallScores[$uid] = ($quizScores[$uid] ?? 0) + ($picwordScores[$uid] ?? 0) + ($crosswordScores[$uid] ?? 0);
        }

        arsort($overallScores);
        $topUserId = array_key_first($overallScores);

        if ($topUserId == $user->id) {
            $badge = Badge::where('type', 'rank_overall')->where('requirement_value', 1)->first();
            if ($badge) {
                $badge->awardToUser($user->id);
                $this->line("Awarded '{$badge->name}' to {$user->username}");
            }
        }
    }
}
