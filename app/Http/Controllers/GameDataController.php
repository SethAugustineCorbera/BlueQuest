<?php

namespace App\Http\Controllers;

use App\Models\QuizQuestion;
use App\Models\CrosswordWord;
use App\Models\PicwordPuzzle;
use Illuminate\Http\Request;

class GameDataController extends Controller
{
    // Quiz methods
    public function quizEasy()
    {
        $questions = QuizQuestion::where('difficulty', 'easy')
            ->orderBy('order')
            ->get()
            ->map(function ($q) {
                $data = [
                    'question' => $q->question,
                    'image' => $q->image,
                ];
                
                if ($q->question_type === 'true_false') {
                    $data['correct'] = $q->correct;
                } elseif ($q->question_type === 'multiple_choice') {
                    $data['answers'] = $q->answers;
                    $data['correct'] = $q->correct_index;
                } else {
                    $data['answer'] = $q->answer;
                }
                
                return $data;
            });
        
        return view('quizD.quize', compact('questions'));
    }

    public function quizMedium()
    {
        $questions = QuizQuestion::where('difficulty', 'medium')
            ->orderBy('order')
            ->get()
            ->map(function ($q) {
                return [
                    'question' => $q->question,
                    'image' => $q->image,
                    'answers' => $q->answers,
                    'correct' => $q->correct_index,
                ];
            });
        
        return view('quizD.quizm', compact('questions'));
    }

    public function quizHard()
    {
        $questions = QuizQuestion::where('difficulty', 'hard')
            ->orderBy('order')
            ->get()
            ->map(function ($q) {
                return [
                    'question' => $q->question,
                    'answer' => $q->answer,
                    'image' => $q->image,
                ];
            });
        
        return view('quizD.quizh', compact('questions'));
    }

    // Crossword methods
    public function crosswordEasy()
    {
        $crossword = CrosswordWord::where('difficulty', 'easy')->first();
        
        if (!$crossword) {
            abort(404, 'Crossword data not found');
        }
        
        return view('crosswordD.crossworde', [
            'words' => $crossword->words,
            'gridSize' => $crossword->grid_size,
            'timeLimit' => $crossword->time_limit,
        ]);
    }

    public function crosswordMedium()
    {
        $crossword = CrosswordWord::where('difficulty', 'medium')->first();
        
        if (!$crossword) {
            abort(404, 'Crossword data not found');
        }
        
        return view('crosswordD.crosswordm', [
            'words' => $crossword->words,
            'gridSize' => $crossword->grid_size,
            'timeLimit' => $crossword->time_limit,
        ]);
    }

    public function crosswordHard()
    {
        $crossword = CrosswordWord::where('difficulty', 'hard')->first();
        
        if (!$crossword) {
            abort(404, 'Crossword data not found');
        }
        
        return view('crosswordD.crosswordh', [
            'words' => $crossword->words,
            'gridSize' => $crossword->grid_size,
            'timeLimit' => $crossword->time_limit,
        ]);
    }

    // Picword methods
    public function picwordEasy()
    {
        $puzzles = PicwordPuzzle::where('difficulty', 'easy')
            ->orderBy('order')
            ->get()
            ->map(function ($p) {
                return [
                    'images' => $p->images,
                    'word' => $p->word,
                    'hints' => $p->hints,
                ];
            });
        
        return view('picwordD.picworde', compact('puzzles'));
    }

    public function picwordMedium()
    {
        $puzzles = PicwordPuzzle::where('difficulty', 'medium')
            ->orderBy('order')
            ->get()
            ->map(function ($p) {
                return [
                    'images' => $p->images,
                    'word' => $p->word,
                    'hints' => $p->hints,
                ];
            });
        
        return view('picwordD.picwordm', compact('puzzles'));
    }

    public function picwordHard()
    {
        $puzzles = PicwordPuzzle::where('difficulty', 'hard')
            ->orderBy('order')
            ->get()
            ->map(function ($p) {
                return [
                    'images' => $p->images,
                    'word' => $p->word,
                    'hints' => $p->hints,
                ];
            });
        
        return view('picwordD.picwordh', compact('puzzles'));
    }
}
