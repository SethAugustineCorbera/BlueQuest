<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\QuizLeaderboard;
use App\Models\PicwordLeaderboard;
use App\Models\CrosswordLeaderboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Add admin middleware if you have one
    }

    public function index()
    {
        return view('admin.dashboard');
    }

    public function gameList()
    {
        return view('admin.game-list');
    }

    public function leaderboard()
    {
        // Top 10 per game, with user name injected for display
        $quizLeaders = QuizLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($leader) {
                $leader->user_name = $leader->user ? ($leader->user->username ?? ($leader->user->name ?? 'Unknown')) : 'Unknown';
                return $leader;
            });

        $picwordLeaders = PicwordLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($leader) {
                $leader->user_name = $leader->user ? ($leader->user->username ?? ($leader->user->name ?? 'Unknown')) : 'Unknown';
                return $leader;
            });

        $crosswordLeaders = CrosswordLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($leader) {
                $leader->user_name = $leader->user ? ($leader->user->username ?? ($leader->user->name ?? 'Unknown')) : 'Unknown';
                return $leader;
            });

        // Get statistics
        $stats = $this->getStatistics();
        
        // Get users with their scores
        $users = User::with('profile')
            ->get()
            ->map(function ($user) {
                $quizScore = QuizLeaderboard::where('user_id', $user->id)->sum('score');
                $picwordScore = PicwordLeaderboard::where('user_id', $user->id)->sum('score');
                $crosswordScore = CrosswordLeaderboard::where('user_id', $user->id)->sum('score');
                $totalScore = $quizScore + $picwordScore + $crosswordScore;
                
                return [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'created_at' => $user->created_at->format('Y-m-d'),
                    'total_score' => $totalScore,
                ];
            });

        return view('admin.admin2', compact('quizLeaders', 'picwordLeaders', 'crosswordLeaders', 'stats', 'users'));
    }

    private function getStatistics()
    {
        $totalUsers = User::count();
        
        // Users who have played at least one game
        $activeUserIds = collect()
            ->merge(QuizLeaderboard::distinct()->pluck('user_id'))
            ->merge(PicwordLeaderboard::distinct()->pluck('user_id'))
            ->merge(CrosswordLeaderboard::distinct()->pluck('user_id'))
            ->unique();
        
        $activeUsers = $activeUserIds->count();

        // Count games played
        $quizPlays = QuizLeaderboard::count();
        $picwordPlays = PicwordLeaderboard::count();
        $crosswordPlays = CrosswordLeaderboard::count();
        
        $gameStats = [
            'quiz' => $quizPlays,
            'picword' => $picwordPlays,
            'crossword' => $crosswordPlays,
        ];
        
        $mostPlayedGame = array_search(max($gameStats), $gameStats);
        $mostPlayedGameName = [
            'quiz' => 'Quiz Game',
            'picword' => '4 Pics 1 Word',
            'crossword' => 'Crossword'
        ][$mostPlayedGame] ?? 'None';

        // Users per day (last 30 days)
        $usersPerDay = User::select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'count' => $item->count
                ];
            });

        return [
            'total_users' => $totalUsers,
            'active_users' => $activeUsers,
            'most_played_game' => $mostPlayedGameName,
            'game_stats' => $gameStats,
            'users_per_day' => $usersPerDay,
        ];
    }

    // API endpoints for Vue.js
    public function getUsers(Request $request)
    {
        $search = $request->get('search', '');
        
        $query = User::with('profile');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $users = $query->get()->map(function ($user) {
            $quizScore = QuizLeaderboard::where('user_id', $user->id)->sum('score');
            $picwordScore = PicwordLeaderboard::where('user_id', $user->id)->sum('score');
            $crosswordScore = CrosswordLeaderboard::where('user_id', $user->id)->sum('score');
            $totalScore = $quizScore + $picwordScore + $crosswordScore;
            
            return [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'created_at' => $user->created_at->format('Y-m-d'),
                'total_score' => $totalScore,
            ];
        });

        return response()->json(['users' => $users]);
    }

    public function getStatisticsApi()
    {
        return response()->json($this->getStatistics());
    }

    public function getLeaderboardsApi()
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

        // Calculate overall leaders
        $userScores = [];
        
        foreach ($quizLeaders as $leader) {
            if (!isset($userScores[$leader['user_id']])) {
                $userScores[$leader['user_id']] = [
                    'user_id' => $leader['user_id'],
                    'user_name' => $leader['user_name'],
                    'quiz_score' => 0,
                    'picword_score' => 0,
                    'crossword_score' => 0,
                    'total_score' => 0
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
                    'total_score' => 0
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
                    'total_score' => 0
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

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function quiz()
    {
        return view('admin.quiz');
    }

    public function picword()
    {
        return view('admin.picword');
    }

    public function crossword()
    {
        return view('admin.crossword');
    }
}