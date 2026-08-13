<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuizLeaderboard;
use App\Models\CrosswordLeaderboard;
use App\Models\PicwordLeaderboard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Events\ScoreUpdated;
class LeaderboardController extends Controller
{
    public function saveScore(Request $request)
    {
        $request->validate([
            'score' => 'required|integer',
            'game_id' => 'required|integer',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Not logged in'], 401);
        }

        // Instead of inserting a new row for every attempt (which creates duplicates),
        // consolidate the user's score so the DB stores the cumulative total.
        // Approach:
        // 1. Calculate the current total for the user (sum of existing rows).
        // 2. Delete existing rows for the user (to avoid duplicates)
        // 3. Insert a single row with the aggregated total + the new score
        // This keeps the table representing one row per user with their total score.
        try {
            DB::beginTransaction();

            $currentTotal = QuizLeaderboard::where('user_id', $user->id)->sum('score');

            // Remove old rows for this user to avoid duplicates
            QuizLeaderboard::where('user_id', $user->id)->delete();

            // Create a single consolidated row with the new total
            QuizLeaderboard::create([
                'user_id' => $user->id,
                'game_id' => $request->game_id,
                'score' => $currentTotal + $request->score,
            ]);

            DB::commit();
            // Broadcast update so admin clients can refresh leaderboards in realtime
            try {
                event(new ScoreUpdated('quiz', $user->id, $currentTotal + $request->score, $user->username ?? ($user->name ?? '')));
            } catch (\Throwable $e) {
                // Don't fail the request if broadcasting fails — log for debugging
                logger()->warning('broadcast:score-updated failed', ['error' => $e->getMessage()]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to save score', 'message' => $e->getMessage()], 500);
        }

        return response()->json(['success' => true, 'total_score' => $currentTotal + $request->score]);
    }

    /**
     * Public API endpoint returning leaderboards JSON suitable for polling clients.
     * Returns top 10 per game and calculated overall leaderboard.
     */
    public function apiLeaderboards()
    {
        $quizLeaders = QuizLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($leader) {
                return [
                    'user_id' => $leader->user_id,
                    'user_name' => $leader->user ? ($leader->user->username ?? ($leader->user->name ?? 'Unknown')) : 'Unknown',
                    'overall_score' => $leader->overall_score,
                ];
            });

        $picwordLeaders = PicwordLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($leader) {
                return [
                    'user_id' => $leader->user_id,
                    'user_name' => $leader->user ? ($leader->user->username ?? ($leader->user->name ?? 'Unknown')) : 'Unknown',
                    'overall_score' => $leader->overall_score,
                ];
            });

        $crosswordLeaders = CrosswordLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($leader) {
                return [
                    'user_id' => $leader->user_id,
                    'user_name' => $leader->user ? ($leader->user->username ?? ($leader->user->name ?? 'Unknown')) : 'Unknown',
                    'overall_score' => $leader->overall_score,
                ];
            });

        // Calculate overall leaders by merging per-game leader lists
        $userScores = [];

        foreach ($quizLeaders as $leader) {
            if (!isset($userScores[$leader['user_id']])) {
                $userScores[$leader['user_id']] = [
                    'user_id' => $leader['user_id'],
                    'user_name' => $leader['user_name'],
                    'quiz_score' => 0,
                    'picword_score' => 0,
                    'crossword_score' => 0,
                    'total_score' => 0,
                ];
            }
            $userScores[$leader['user_id']]['quiz_score'] = $leader['overall_score'];
        }

        foreach ($picwordLeaders as $leader) {
            if (!isset($userScores[$leader['user_id']])) {
                $userScores[$leader['user_id']] = [
                    'user_id' => $leader['user_id'],
                    'user_name' => $leader['user_name'],
                    'quiz_score' => 0,
                    'picword_score' => 0,
                    'crossword_score' => 0,
                    'total_score' => 0,
                ];
            }
            $userScores[$leader['user_id']]['picword_score'] = $leader['overall_score'];
        }

        foreach ($crosswordLeaders as $leader) {
            if (!isset($userScores[$leader['user_id']])) {
                $userScores[$leader['user_id']] = [
                    'user_id' => $leader['user_id'],
                    'user_name' => $leader['user_name'],
                    'quiz_score' => 0,
                    'picword_score' => 0,
                    'crossword_score' => 0,
                    'total_score' => 0,
                ];
            }
            $userScores[$leader['user_id']]['crossword_score'] = $leader['overall_score'];
        }

        $overallLeaders = array_map(function ($user) {
            $user['total_score'] = $user['quiz_score'] + $user['picword_score'] + $user['crossword_score'];
            return $user;
        }, $userScores);

        usort($overallLeaders, function ($a, $b) {
            return $b['total_score'] - $a['total_score'];
        });

        $overallLeaders = array_slice($overallLeaders, 0, 10);

        return response()->json([
            'quiz' => $quizLeaders,
            'picword' => $picwordLeaders,
            'crossword' => $crosswordLeaders,
            'overall' => $overallLeaders,
        ]);
    }


    public function index()
    {
        $leaders = QuizLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($leader) {
                // users table uses `username` per your migration, use that for display
                $leader->user_name = $leader->user ? ($leader->user->username ?? ($leader->user->name ?? 'Unknown')) : 'Unknown';
                return $leader;
            });

        return view('games.quiz', compact('leaders'));
    }

    // Crossword leaderboard index
    public function indexCrossword()
    {
        $leaders = CrosswordLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($leader) {
                $leader->user_name = $leader->user ? ($leader->user->username ?? ($leader->user->name ?? 'Unknown')) : 'Unknown';
                return $leader;
            });

        return view('games.crossword', compact('leaders'));
    }

    // Save crossword score (consolidated per-user)
    public function saveCrosswordScore(Request $request)
    {
        $request->validate([
            'score' => 'required|integer',
            'game_id' => 'required|integer',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Not logged in'], 401);
        }

        try {
            DB::beginTransaction();

            $currentTotal = CrosswordLeaderboard::where('user_id', $user->id)->sum('score');
            CrosswordLeaderboard::where('user_id', $user->id)->delete();

            CrosswordLeaderboard::create([
                'user_id' => $user->id,
                'game_id' => $request->game_id,
                'score' => $currentTotal + $request->score,
            ]);

            DB::commit();
            try {
                event(new ScoreUpdated('crossword', $user->id, $currentTotal + $request->score, $user->username ?? ($user->name ?? '')));
            } catch (\Throwable $e) {
                logger()->warning('broadcast:score-updated failed', ['error' => $e->getMessage()]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to save crossword score', 'message' => $e->getMessage()], 500);
        }

        return response()->json(['success' => true, 'total_score' => $currentTotal + $request->score]);
    }

    // Picword leaderboard index
    public function indexPicword()
    {
        $leaders = PicwordLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($leader) {
                $leader->user_name = $leader->user ? ($leader->user->username ?? ($leader->user->name ?? 'Unknown')) : 'Unknown';
                return $leader;
            });

        return view('games.picword', compact('leaders'));
    }

    // Overall leaderboard index
    public function indexOverall()
    {
        // Get all users who have played any games
        $usersWithScores = collect();

        // Get quiz scores
        $quizScores = QuizLeaderboard::select('user_id', DB::raw('SUM(score) as total_score'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        // Get picword scores
        $picwordScores = PicwordLeaderboard::select('user_id', DB::raw('SUM(score) as total_score'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        // Get crossword scores
        $crosswordScores = CrosswordLeaderboard::select('user_id', DB::raw('SUM(score) as total_score'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        // Combine all users
        $allUserIds = collect(array_merge(
            array_keys($quizScores->toArray()),
            array_keys($picwordScores->toArray()),
            array_keys($crosswordScores->toArray())
        ))->unique();

        foreach ($allUserIds as $userId) {
            $user = User::find($userId);
            if ($user) {
                $totalScore = ($quizScores[$userId]->total_score ?? 0) +
                             ($picwordScores[$userId]->total_score ?? 0) +
                             ($crosswordScores[$userId]->total_score ?? 0);

                $usersWithScores->push([
                    'user_id' => $userId,
                    'user_name' => $user->username ?? ($user->name ?? 'Unknown'),
                    'total_score' => $totalScore,
                    'quiz_score' => $quizScores[$userId]->total_score ?? 0,
                    'picword_score' => $picwordScores[$userId]->total_score ?? 0,
                    'crossword_score' => $crosswordScores[$userId]->total_score ?? 0,
                ]);
            }
        }

        $leaders = $usersWithScores->sortByDesc('total_score')->take(10)->values();

        return view('games.overall', compact('leaders'));
    }

    // Save picword score (consolidated per-user)
    public function savePicwordScore(Request $request)
    {
        $request->validate([
            'score' => 'required|integer',
            'game_id' => 'required|integer',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Not logged in'], 401);
        }

        try {
            DB::beginTransaction();

            $currentTotal = PicwordLeaderboard::where('user_id', $user->id)->sum('score');
            PicwordLeaderboard::where('user_id', $user->id)->delete();

            PicwordLeaderboard::create([
                'user_id' => $user->id,
                'game_id' => $request->game_id,
                'score' => $currentTotal + $request->score,
            ]);

            DB::commit();
            try {
                event(new ScoreUpdated('picword', $user->id, $currentTotal + $request->score, $user->username ?? ($user->name ?? '')));
            } catch (\Throwable $e) {
                logger()->warning('broadcast:score-updated failed', ['error' => $e->getMessage()]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to save picword score', 'message' => $e->getMessage()], 500);
        }

        return response()->json(['success' => true, 'total_score' => $currentTotal + $request->score]);
    }

}
