<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\AdminLeaderboardController;
use App\Http\Controllers\GameDataController;
use App\Http\Middleware\RedirectIfNotAuthenticatedBack;
use App\Http\Middleware\EnsureAdmin;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/places', function () {
    return view('places');
});
Route::get('/trivia', function () {
    return view('trivia');
});
Route::get('/test', function () {
    return view('test');
});
Route::get('/search', [\App\Http\Controllers\ProfileController::class, 'searchPage']);

// Route::get('/Uprofile', function () {
//     return view('profile');
// });

Route::get('/admin2', [AdminLeaderboardController::class, 'index'])->middleware(['auth', EnsureAdmin::class]);

// Game Management Routes
Route::prefix('admin/games')->middleware(['auth', EnsureAdmin::class])->group(function () {
    // Quiz Questions
    Route::get('/quiz-question/{id}', [AdminLeaderboardController::class, 'getQuizQuestion'])->name('admin.quiz-question.get');
    Route::get('/quiz-questions', [AdminLeaderboardController::class, 'getQuizQuestions'])->name('admin.quiz-questions.list');
    Route::post('/quiz-question', [AdminLeaderboardController::class, 'createQuizQuestion'])->name('admin.quiz-question.create');
    Route::put('/quiz-question/{id}', [AdminLeaderboardController::class, 'updateQuizQuestion'])->name('admin.quiz-question.update');
    Route::delete('/quiz-question/{id}', [AdminLeaderboardController::class, 'deleteQuizQuestion'])->name('admin.quiz-question.delete');
    
    // Crossword Words
    Route::get('/crossword-word/{id}', [AdminLeaderboardController::class, 'getCrosswordWord'])->name('admin.crossword-word.get');
    Route::get('/crossword-words', [AdminLeaderboardController::class, 'getCrosswordWords'])->name('admin.crossword-words.list');
    Route::post('/crossword-word', [AdminLeaderboardController::class, 'createCrosswordWord'])->name('admin.crossword-word.create');
    Route::put('/crossword-word/{id}', [AdminLeaderboardController::class, 'updateCrosswordWord'])->name('admin.crossword-word.update');
    Route::delete('/crossword-word/{id}', [AdminLeaderboardController::class, 'deleteCrosswordWord'])->name('admin.crossword-word.delete');
    
    // Picword Puzzles
    Route::get('/picword-puzzle/{id}', [AdminLeaderboardController::class, 'getPicwordPuzzle'])->name('admin.picword-puzzle.get');
    Route::get('/picword-puzzles', [AdminLeaderboardController::class, 'getPicwordPuzzles'])->name('admin.picword-puzzles.list');
    Route::post('/picword-puzzle', [AdminLeaderboardController::class, 'createPicwordPuzzle'])->name('admin.picword-puzzle.create');
    Route::put('/picword-puzzle/{id}', [AdminLeaderboardController::class, 'updatePicwordPuzzle'])->name('admin.picword-puzzle.update');
    Route::delete('/picword-puzzle/{id}', [AdminLeaderboardController::class, 'deletePicwordPuzzle'])->name('admin.picword-puzzle.delete');
});
Route::get('/protect', function () {
    return view('protect');
});
Route::get('/try', function () {
    return view('try');
});
Route::get('/try2', function () {
    return view('try2');
});
Route::get('/trashafter', function () {
    return view('trashafter');
});


// dria ang route sa games
Route::get('/games', function () {
    return view('games.games');
});
use App\Http\Middleware\RedirectIfNotAuthenticatedToHome;

// Games are public now; guests may play. Saving scores still requires authentication.
Route::get('/quiz', [LeaderboardController::class, 'index'])->name('quiz.home');
Route::get('/crossword', [LeaderboardController::class, 'indexCrossword'])->name('games.crossword');
Route::get('/picword', [LeaderboardController::class, 'indexPicword'])->name('games.picword');
Route::get('/seaweed', function () {
    return view('games.seaweed');
});
Route::get('/cleanocean', function () {
    return view('games.cleanocean');
});
Route::get('/cleanup', function () {
    return view('games.cleanup');
});

// Leaderboard route
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard.index');

// Public API endpoint for leaderboard polling (used by admin polling or public clients)
Route::get('/api/leaderboard', [LeaderboardController::class, 'apiLeaderboards']);
Route::post('/save-score', [LeaderboardController::class, 'saveScore'])->middleware('auth');

// Crossword & Picword leaderboards
Route::get('/crossword-leaderboard', [LeaderboardController::class, 'indexCrossword'])->name('leaderboard.crossword');
Route::post('/save-crossword-score', [LeaderboardController::class, 'saveCrosswordScore'])->middleware('auth');

Route::get('/picword-leaderboard', [LeaderboardController::class, 'indexPicword'])->name('leaderboard.picword');
Route::get('/overall-leaderboard', [LeaderboardController::class, 'indexOverall'])->name('leaderboard.overall');
Route::post('/save-picword-score', [LeaderboardController::class, 'savePicwordScore'])->middleware('auth');

// API: check if the authenticated user already played a game
Route::get('/played/{game_id}', [LeaderboardController::class, 'hasPlayed'])->middleware('auth');

// quiz game 
Route::get('/quize', [GameDataController::class, 'quizEasy']);
Route::get('/quizm', [GameDataController::class, 'quizMedium']);
Route::get('/quizh', [GameDataController::class, 'quizHard']);

// 4pic 1word game
Route::get('/picworde', [GameDataController::class, 'picwordEasy']);
Route::get('/picwordm', [GameDataController::class, 'picwordMedium']);
Route::get('/picwordh', [GameDataController::class, 'picwordHard']);

//crossword game
Route::get('/crossworde', [GameDataController::class, 'crosswordEasy']);
Route::get('/crosswordm', [GameDataController::class, 'crosswordMedium']);
Route::get('/crosswordh', [GameDataController::class, 'crosswordHard']);


use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/check-login', [AuthController::class, 'checkLogin']);
Route::get('/check-availability', [AuthController::class, 'checkAvailability']);
Route::get('/logout', [AuthController::class, 'logout']);


use App\Http\Controllers\AdminController;

Route::prefix('admin')->middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/game-list', [AdminController::class, 'gameList'])->name('admin.game-list');
    Route::get('/leaderboard', [AdminController::class, 'leaderboard'])->name('admin.leaderboard');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/quiz', [AdminController::class, 'quiz'])->name('admin.quiz');
    Route::get('/picword', [AdminController::class, 'picword'])->name('admin.picword');
    Route::get('/crossword', [AdminController::class, 'crossword'])->name('admin.crossword');
    
    // API endpoints for Vue.js
    Route::get('/api/users', [AdminController::class, 'getUsers'])->name('admin.api.users');
    Route::get('/api/statistics', [AdminController::class, 'getStatisticsApi'])->name('admin.api.statistics');
    Route::get('/api/leaderboards', [AdminController::class, 'getLeaderboardsApi'])->name('admin.api.leaderboards');
});

use App\Http\Controllers\ProfileController;

Route::get('/Uprofile', [ProfileController::class, 'show'])->name('profile.show')->middleware(RedirectIfNotAuthenticatedBack::class);
Route::post('/update-profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

Route::post('/update-bio', [ProfileController::class, 'updateBio'])->name('update.bio')->middleware('auth');
Route::post('/update-birth', [ProfileController::class, 'updateBirthDate'])->name('update.birth')->middleware('auth');
Route::post('/update-image', [ProfileController::class, 'updateImage'])->name('update.image')->middleware('auth');
Route::get('/api/profile-stats', [ProfileController::class, 'getProfileStatsApi'])->name('profile.api.stats')->middleware('auth');