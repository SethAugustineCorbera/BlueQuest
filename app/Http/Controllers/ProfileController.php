<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Profile;
use App\Models\QuizLeaderboard;
use App\Models\CrosswordLeaderboard;
use App\Models\PicwordLeaderboard;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        // Load the profile relationship
        $user->load('profile');

        // Ensure the user has a profile (auto-create if not)
        if (!$user->profile) {
            $user->profile()->create([
                'username' => $user->username,
                'bio' => '',
                'birth' => null,
                'image' => null,
            ]);
            // Reload the profile after creation
            $user->load('profile');
        }

        // Compute leaderboard-related stats for the profile view
        $quizScore = QuizLeaderboard::where('user_id', $user->id)->sum('score');
        $crosswordScore = CrosswordLeaderboard::where('user_id', $user->id)->sum('score');
        $picwordScore = PicwordLeaderboard::where('user_id', $user->id)->sum('score');

        $quizGames = QuizLeaderboard::where('user_id', $user->id)->distinct()->count('game_id');
        $crosswordGames = CrosswordLeaderboard::where('user_id', $user->id)->distinct()->count('game_id');
        $picwordGames = PicwordLeaderboard::where('user_id', $user->id)->distinct()->count('game_id');
        $gamesPlayed = $quizGames + $crosswordGames + $picwordGames;
        $successRate = 0;

        $totalScore = $quizScore + $crosswordScore + $picwordScore;

        $badges = $this->buildRankBadges($user);

        // Build avatar URL from database - ALWAYS load from database for permanent display
        // Get fresh profile data directly from database (not from relationship cache)
        $profile = Profile::where('user_id', $user->id)->first();
        
        // Build avatar URL from database image path
        if ($profile && $profile->image) {
            // Image exists in database - build full URL
            $avatarUrl = asset('storage/' . $profile->image);
        } else {
            // No image in database - use default
            $avatarUrl = 'https://i.pravatar.cc/300?img=33';
        }

        return view('profile', [
            'user' => $user,
            'quizScore' => $quizScore,
            'crosswordScore' => $crosswordScore,
            'picwordScore' => $picwordScore,
            'totalScore' => $totalScore,
            'gamesPlayed' => $gamesPlayed,
            'successRate' => $successRate,
            'badges' => $badges,
            'avatarUrl' => $avatarUrl,
        ]);
    }

    private function buildRankBadges(User $user): array
    {
        $badges = [];
        $now = Carbon::now();

        $leaderboards = [
            'Quiz' => QuizLeaderboard::class,
            '4 Pics 1 Word' => PicwordLeaderboard::class,
            'Crossword' => CrosswordLeaderboard::class,
        ];

        foreach ($leaderboards as $label => $model) {
            $topUser = $model::select('user_id', DB::raw('SUM(score) as total_score'))
                ->groupBy('user_id')
                ->orderByDesc('total_score')
                ->first();

            if ($topUser && $topUser->user_id === $user->id) {
                $badges[] = [
                    'name' => "Game Rank 1 - {$label}",
                    'description' => "Rank 1 in {$label} leaderboard",
                    'image' => 'images/rank.png',
                    'unlocked_at' => $now,
                ];
            }
        }

        $overallTop = $this->getOverallTopUserId();
        if ($overallTop && $overallTop === $user->id) {
            $badges[] = [
                'name' => 'Overall Rank 1',
                'description' => 'Reach rank 1 in the overall leaderboard',
                'image' => 'images/high-score.png',
                'unlocked_at' => $now,
            ];
        }

        return $badges;
    }

    private function getOverallTopUserId(): ?int
    {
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

        if (empty($overallScores)) {
            return null;
        }

        arsort($overallScores);
        return array_key_first($overallScores);
    }

    public function updateBio(Request $request)
    {
        $request->validate(['bio' => 'nullable|string|max:500']);
        $user = Auth::user();

        $user->profile->update(['bio' => $request->bio]);

        return response()->json(['success' => true]);
    }

    public function updateBirthDate(Request $request)
    {
        $request->validate(['birth' => 'nullable|date']);
        $user = Auth::user();

        $user->profile->update(['birth' => $request->birth]);

        return response()->json(['success' => true,'birth' => optional($user->profile->birth)->format('Y-m-d'),]);
    }

    public function updateImage(Request $request)
    {
        // Ensure the user is authenticated
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Not authenticated'], 401);
        }

        // Load profile relationship
        $user->load('profile');

        // Validate upload (allow larger common types like webp and up to 5MB)
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120', // size in KB
        ]);

        if (!$request->hasFile('image')) {
            return response()->json(['error' => 'No image uploaded'], 422);
        }

        $file = $request->file('image');
        if (!$file->isValid()) {
            return response()->json(['error' => 'Uploaded file is not valid'], 422);
        }

        try {
            // Step 1: Store file in storage (/storage/app/public/profile_images)
            $path = $file->store('profile_images', 'public');

            // Step 2: Use transaction to update database and remove old file safely
            DB::beginTransaction();

            // Grab previous image path so we can delete it after successful update
            $existingProfile = Profile::where('user_id', $user->id)->first();
            $oldPath = $existingProfile && $existingProfile->image ? $existingProfile->image : null;

            // Ensure profile exists and contains a username (some setups require it)
            $profile = Profile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'image' => $path,
                ]
            );

            DB::commit();

            // Step 3: If there was an old file, attempt to delete it (best-effort)
            if ($oldPath && $oldPath !== $path) {
                try {
                    Storage::disk('public')->delete($oldPath);
                } catch (\Exception $ignored) {
                    // we don't want deletion failures to break the request; just keep going
                }
            }

            // Step 4: Translate database path to full URL using asset()
            $imageUrl = asset('storage/' . $profile->image);

            return response()->json([
                'success' => true,
                'image_url' => $imageUrl,
                'image_path' => $profile->image,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            // Log error for server-side debugging (Laravel log)
            logger()->error('profile:update-image failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);

            return response()->json(['error' => 'Failed to store file', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Generic profile update (username, birth, bio)
     * Route: POST /update-profile
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Not authenticated'], 401);
        }

        $request->validate([
            'username' => ['nullable', 'string', 'min:3', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'birth' => 'nullable|date',
            'bio' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Update user row (username)
            if ($request->filled('username')) {
                $user->username = $request->username;
                $user->save();
            }

            // Ensure profile exists and update provided fields
            $profile = Profile::firstOrCreate(['user_id' => $user->id], [
                'username' => $user->username,
                'bio' => '',
                'birth' => null,
            ]);

            $updateData = [];
            if ($request->has('birth')) $updateData['birth'] = $request->birth;
            if ($request->has('bio')) $updateData['bio'] = $request->bio;
            if ($request->has('username')) $updateData['username'] = $user->username;

            if (!empty($updateData)) {
                $profile->update($updateData);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'username' => $user->username,
                'birth' => optional($profile->birth)->format('Y-m-d'),
                'bio' => $profile->bio,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            logger()->error('profile:update failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to update profile', 'message' => $e->getMessage()], 500);
        }
    }

    public function getProfileStatsApi()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Not authenticated'], 401);
        }

        $quizScore = QuizLeaderboard::where('user_id', $user->id)->sum('score');
        $crosswordScore = CrosswordLeaderboard::where('user_id', $user->id)->sum('score');
        $picwordScore = PicwordLeaderboard::where('user_id', $user->id)->sum('score');

        $badges = $this->buildRankBadges($user);

        return response()->json([
            'quiz_score' => $quizScore,
            'crossword_score' => $crosswordScore,
            'picword_score' => $picwordScore,
            'badges' => $badges,
        ]);
    }

    /**
     * Search page: render the `search` view for a given query (id or username)
     * GET /search?q=...
     */
    public function searchPage(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $user = null;
        if ($q !== '') {
            if (ctype_digit($q)) {
                $user = User::with('profile')->find((int) $q);
            }

            if (!$user) {
                // try exact username then partial
                $user = User::with('profile')->where('username', $q)->first();
            }

            if (!$user) {
                $user = User::with('profile')->where('username', 'like', "%{$q}%")->first();
            }
        }

        // If not found, prepare a dummy user object so the Blade template can render safely
        if (!$user) {
            $user = new User();
            $user->id = 0;
            $user->username = 'Not found';
            $profile = new Profile();
            $profile->bio = '';
            $profile->birth = null;
            $profile->image = null;
            $user->setRelation('profile', $profile);

            $quizScore = 0; $crosswordScore = 0; $picwordScore = 0;
            $badges = [];
            $avatarUrl = 'https://via.placeholder.com/300x300?text=No+User';
            $found = false;
        } else {
            $found = true;
            // ensure profile exists
            if (!$user->profile) {
                $prof = Profile::firstOrCreate(['user_id' => $user->id], ['username' => $user->username, 'bio' => '', 'birth' => null]);
                $user->setRelation('profile', $prof);
            }

            $quizScore = QuizLeaderboard::where('user_id', $user->id)->sum('score');
            $crosswordScore = CrosswordLeaderboard::where('user_id', $user->id)->sum('score');
            $picwordScore = PicwordLeaderboard::where('user_id', $user->id)->sum('score');

            $badges = $this->buildRankBadges($user);

            if ($user->profile && $user->profile->image) {
                $avatarUrl = asset('storage/' . $user->profile->image);
            } else {
                $avatarUrl = 'https://i.pravatar.cc/300?img=33';
            }
        }

        return view('search', [
            'user' => $user,
            'quizScore' => $quizScore ?? 0,
            'crosswordScore' => $crosswordScore ?? 0,
            'picwordScore' => $picwordScore ?? 0,
            'badges' => $badges ?? [],
            'avatarUrl' => $avatarUrl ?? 'https://i.pravatar.cc/300?img=33',
            'found' => $found,
        ]);
    }
}
