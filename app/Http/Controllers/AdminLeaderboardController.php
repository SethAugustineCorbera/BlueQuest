<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuizLeaderboard;
use App\Models\CrosswordLeaderboard;
use App\Models\PicwordLeaderboard;
use App\Models\QuizQuestion;
use App\Models\CrosswordWord;
use App\Models\PicwordPuzzle;
use App\Models\Badge;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminLeaderboardController extends Controller
{
    public function index()
    {
        // Fetch top 10 for each game separately and pass all three to the view
        $quizLeaders = QuizLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($item) {
                $item->user_name = $item->user ? ($item->user->username ?? ($item->user->name ?? 'Unknown')) : 'Unknown';
                return $item;
            });

        $picwordLeaders = PicwordLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($item) {
                $item->user_name = $item->user ? ($item->user->username ?? ($item->user->name ?? 'Unknown')) : 'Unknown';
                return $item;
            });

        $crosswordLeaders = CrosswordLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($item) {
                $item->user_name = $item->user ? ($item->user->username ?? ($item->user->name ?? 'Unknown')) : 'Unknown';
                return $item;
            });

        // Fetch game data for management
        $quizQuestions = QuizQuestion::orderBy('difficulty')->orderBy('order')->get()->groupBy('difficulty');
        $crosswordWords = CrosswordWord::orderBy('difficulty')->get();
        $picwordPuzzles = PicwordPuzzle::orderBy('difficulty')->orderBy('order')->get()->groupBy('difficulty');

        // Fetch overall leaderboard (combined scores)
        $overallLeaders = collect();

        // Get all users who have played any games
        $usersWithScores = collect();

        // Get quiz scores
        $quizScores = QuizLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as total_score'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        // Get picword scores
        $picwordScores = PicwordLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as total_score'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        // Get crossword scores
        $crosswordScores = CrosswordLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as total_score'))
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        // Combine all users
        $allUserIds = collect(array_merge(
            $quizScores->keys()->toArray(),
            $picwordScores->keys()->toArray(),
            $crosswordScores->keys()->toArray()
        ))->unique();

        foreach ($allUserIds as $userId) {
            $user = User::find($userId);
            if ($user) {
                $totalScore = ($quizScores[$userId]->total_score ?? 0) +
                             ($picwordScores[$userId]->total_score ?? 0) +
                             ($crosswordScores[$userId]->total_score ?? 0);

                $overallLeaders->push([
                    'user_id' => $userId,
                    'user_name' => $user->username ?? ($user->name ?? 'Unknown'),
                    'total_score' => $totalScore,
                    'quiz_score' => $quizScores[$userId]->total_score ?? 0,
                    'picword_score' => $picwordScores[$userId]->total_score ?? 0,
                    'crossword_score' => $crosswordScores[$userId]->total_score ?? 0,
                ]);
            }
        }

        $overallLeaders = $overallLeaders->sortByDesc('total_score')->take(10)->values();

        return view('admin.admin2', compact('quizLeaders', 'picwordLeaders', 'crosswordLeaders', 'overallLeaders', 'quizQuestions', 'crosswordWords', 'picwordPuzzles'));
    }

    // Crossword leaderboard index
    public function indexCrossword()
    {
        $crosswordLeaders = CrosswordLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($crosswordLeaders) {
                $crosswordLeaders->user_name = $crosswordLeaders->user ? ($crosswordLeaders->user->username ?? ($crosswordLeaders->user->name ?? 'Unknown')) : 'Unknown';
                return $crosswordLeaders;
            });

        return view('admin.admin2', compact('crosswordLeaders'));
    }
    // Picword leaderboard index
    public function indexPicword()
    {
        $picwordLeaders = PicwordLeaderboard::with('user')
            ->select('user_id', DB::raw('SUM(score) as overall_score'))
            ->groupBy('user_id')
            ->orderByDesc('overall_score')
            ->take(10)
            ->get()
            ->map(function ($picwordLeaders) {
                $picwordLeaders->user_name = $picwordLeaders->user ? ($picwordLeaders->user->username ?? ($picwordLeaders->user->name ?? 'Unknown')) : 'Unknown';
                return $picwordLeaders;
            });

        return view('admin.admin2', compact('picwordLeaders'));
    }

    // Game Management CRUD methods
    public function getQuizQuestion($id)
    {
        $question = QuizQuestion::findOrFail($id);
        return response()->json($question);
    }

    public function updateQuizQuestion(Request $request, $id)
    {
        $request->validate([
            'question' => 'required|string',
            'image' => 'nullable',
            'question_type' => 'required|in:text_answer,true_false,multiple_choice',
            'answer' => 'nullable|string',
            'correct' => 'nullable|boolean',
            'answers' => 'nullable|array',
            'correct_index' => 'nullable|integer',
            'order' => 'required|integer',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        $data = $request->all();
        // handle uploaded image file using Storage (public disk)
        if ($request->hasFile('image')) {
            $f = $request->file('image');
            $path = Storage::disk('public')->putFile('quiz', $f);
            $data['image'] = 'storage/' . $path; // accessible via /storage/{path}
        }

        $question = QuizQuestion::findOrFail($id);
        $question->update($data);

        // refresh model and return the updated resource so front-end can update UI without reloading
        $question->refresh();

        return response()->json(['success' => true, 'message' => 'Question updated successfully', 'data' => $question]);
    }

    public function createQuizQuestion(Request $request)
    {
        $request->validate([
            'question' => 'required|string',
            'image' => 'nullable',
            'question_type' => 'required|in:text_answer,true_false,multiple_choice',
            'answer' => 'nullable|string',
            'correct' => 'nullable|boolean',
            'answers' => 'nullable|array',
            'correct_index' => 'nullable|integer',
            'order' => 'required|integer',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
            $f = $request->file('image');
            $path = Storage::disk('public')->putFile('quiz', $f);
            $data['image'] = 'storage/' . $path;
        }

        $question = QuizQuestion::create($data);

        // return the created model so front-end can append it to the UI without a full reload
        return response()->json(['success' => true, 'message' => 'Question created successfully', 'data' => $question]);
    }

    public function deleteQuizQuestion($id)
    {
        QuizQuestion::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Question deleted successfully', 'id' => $id]);
    }

    // Return all quiz questions grouped by difficulty (used by front-end to refresh a view)
    public function getQuizQuestions()
    {
        $questions = QuizQuestion::orderBy('difficulty')->orderBy('order')->get()->groupBy('difficulty');
        return response()->json(['success' => true, 'data' => $questions]);
    }

    public function getCrosswordWord($id)
    {
        $crossword = CrosswordWord::findOrFail($id);
        return response()->json($crossword);
    }

    public function updateCrosswordWord(Request $request, $id)
    {
        $request->validate([
            'words' => 'required|array',
            'grid_size' => 'required|integer|min:5|max:20',
            'time_limit' => 'required|integer|min:60',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        $crossword = CrosswordWord::findOrFail($id);
        $crossword->update($request->all());

        $crossword->refresh();

        return response()->json(['success' => true, 'message' => 'Crossword updated successfully', 'data' => $crossword]);
    }

    public function createCrosswordWord(Request $request)
    {
        $request->validate([
            'words' => 'required|array',
            'grid_size' => 'required|integer|min:5|max:20',
            'time_limit' => 'required|integer|min:60',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        $crossword = CrosswordWord::create($request->all());

        return response()->json(['success' => true, 'message' => 'Crossword created successfully', 'data' => $crossword]);
    }

    public function deleteCrosswordWord($id)
    {
        CrosswordWord::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Crossword deleted successfully', 'id' => $id]);
    }

    // Return all crossword words grouped by difficulty
    public function getCrosswordWords()
    {
        $words = CrosswordWord::orderBy('difficulty')->get()->groupBy('difficulty');
        return response()->json(['success' => true, 'data' => $words]);
    }

    public function getPicwordPuzzle($id)
    {
        $puzzle = PicwordPuzzle::findOrFail($id);
        return response()->json($puzzle);
    }

    public function updatePicwordPuzzle(Request $request, $id)
    {
        // Validate basic fields
        $request->validate([
            'word' => 'required|string',
            'hints' => 'required',
            'order' => 'required|integer',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        // Handle uploaded files (images[]) and/or existing image paths (images[] as strings)
        $storedPaths = [];
        if ($request->hasFile('images')) {
            $files = $request->file('images');
            foreach ($files as $f) {
                if (!$f) continue;
                $path = Storage::disk('public')->putFile('picword', $f);
                $storedPaths[] = 'storage/' . $path;
            }
        }

        $inputPaths = $request->input('images') ?? [];
        if (!is_array($inputPaths)) $inputPaths = [$inputPaths];

        $images = array_values(array_merge($inputPaths, $storedPaths));

        if (count($images) < 4) {
            return response()->json(['success' => false, 'message' => 'Please provide 4 images (upload or keep existing).'], 422);
        }

        $puzzle = PicwordPuzzle::findOrFail($id);

        $puzzle->difficulty = $request->input('difficulty');
        $puzzle->word = $request->input('word');
        $puzzle->hints = is_array($request->input('hints')) ? $request->input('hints') : (array) $request->input('hints');
        $puzzle->order = $request->input('order');
        $puzzle->images = array_slice($images, 0, 4);
        $puzzle->save();

        $puzzle->refresh();

        return response()->json(['success' => true, 'message' => 'Puzzle updated successfully', 'data' => $puzzle]);
    }

    public function createPicwordPuzzle(Request $request)
    {
        // Validate basic fields
        $request->validate([
            'word' => 'required|string',
            'hints' => 'required',
            'order' => 'required|integer',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        $storedPaths = [];
        if ($request->hasFile('images')) {
            $files = $request->file('images');
            foreach ($files as $f) {
                if (!$f) continue;
                $path = Storage::disk('public')->putFile('picword', $f);
                $storedPaths[] = 'storage/' . $path;
            }
        }

        $inputPaths = $request->input('images') ?? [];
        if (!is_array($inputPaths)) $inputPaths = [$inputPaths];

        $images = array_values(array_merge($inputPaths, $storedPaths));

        if (count($images) < 4) {
            return response()->json(['success' => false, 'message' => 'Please provide 4 images (upload or keep existing).'], 422);
        }

        $puzzle = PicwordPuzzle::create([
            'difficulty' => $request->input('difficulty'),
            'word' => $request->input('word'),
            'hints' => is_array($request->input('hints')) ? $request->input('hints') : (array) $request->input('hints'),
            'order' => $request->input('order'),
            'images' => array_slice($images, 0, 4),
        ]);

        return response()->json(['success' => true, 'message' => 'Puzzle created successfully', 'data' => $puzzle]);
    }

    public function deletePicwordPuzzle($id)
    {
        PicwordPuzzle::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Puzzle deleted successfully', 'id' => $id]);
    }

    // Return all picword puzzles grouped by difficulty
    public function getPicwordPuzzles()
    {
        $puzzles = PicwordPuzzle::orderBy('difficulty')->orderBy('order')->get()->groupBy('difficulty');
        return response()->json(['success' => true, 'data' => $puzzles]);
    }
}
