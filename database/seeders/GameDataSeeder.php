<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\QuizQuestion;
use App\Models\CrosswordWord;
use App\Models\PicwordPuzzle;

class GameDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Quiz Questions - Easy (True/False)
        QuizQuestion::create([
            'difficulty' => 'easy',
            'question' => 'Single-use plastics like straws and bags harm marine life.',
            'image' => 'images/pollutionEasy/plastic.jpg',
            'question_type' => 'true_false',
            'correct' => true,
            'order' => 1,
        ]);

        QuizQuestion::create([
            'difficulty' => 'easy',
            'question' => 'Ghost nets are beneficial for fish because they act as new reefs.',
            'image' => 'images/pollutionEasy/Ghostnet.jpg',
            'question_type' => 'true_false',
            'correct' => false,
            'order' => 2,
        ]);

        QuizQuestion::create([
            'difficulty' => 'easy',
            'question' => 'Noise pollution from ships affects whales and dolphins.',
            'image' => 'images/pollutionEasy/Ships.jpg',
            'question_type' => 'true_false',
            'correct' => true,
            'order' => 3,
        ]);

        QuizQuestion::create([
            'difficulty' => 'easy',
            'question' => 'Eutrophication is caused by excess nutrients in water.',
            'image' => 'images/pollutionEasy/algaebloom.jpg',
            'question_type' => 'true_false',
            'correct' => true,
            'order' => 4,
        ]);

        QuizQuestion::create([
            'difficulty' => 'easy',
            'question' => 'Mercury in fish is harmless to humans.',
            'image' => 'images/pollutionEasy/metalpollution.avif',
            'question_type' => 'true_false',
            'correct' => false,
            'order' => 5,
        ]);

        // Quiz Questions - Medium (Multiple Choice)
        QuizQuestion::create([
            'difficulty' => 'medium',
            'question' => 'Oil spills mainly affect marine life by:',
            'image' => 'images/Medium/Pollution/oilspill.webp',
            'question_type' => 'multiple_choice',
            'answers' => ['Coating animals bodies and suffocating them', 'They help fish grow', 'They clean the water', 'They dissolve naturally'],
            'correct_index' => 0,
            'order' => 1,
        ]);

        QuizQuestion::create([
            'difficulty' => 'medium',
            'question' => 'What happens when microplastics enter the food chain?',
            'image' => 'images/Medium/Pollution/microplastic.png',
            'question_type' => 'multiple_choice',
            'answers' => ['They help fish grow', 'They accumulate in animals bodies', 'They clean the water', 'They dissolve naturally'],
            'correct_index' => 1,
            'order' => 2,
        ]);

        QuizQuestion::create([
            'difficulty' => 'medium',
            'question' => 'Which chemical is responsible for ocean acidification?',
            'image' => 'images/Medium/Pollution/Acidification.jpg',
            'question_type' => 'multiple_choice',
            'answers' => ['Sodium', 'Mercury', 'Nitrogen', 'Carbon dioxide'],
            'correct_index' => 3,
            'order' => 3,
        ]);

        QuizQuestion::create([
            'difficulty' => 'medium',
            'question' => 'Ghost nets continue harming animals because:',
            'image' => 'images/Medium/Pollution/ghostNets.jpg',
            'question_type' => 'multiple_choice',
            'answers' => ['They biodegrade immediately', 'They attract predators', 'They drift in the ocean for years', 'They create artificial reefs'],
            'correct_index' => 2,
            'order' => 4,
        ]);

        QuizQuestion::create([
            'difficulty' => 'medium',
            'question' => 'Mercury contamination in seafood can affect humans by:',
            'image' => 'images/Medium/Pollution/mercury.webp',
            'question_type' => 'multiple_choice',
            'answers' => ['Improving brain function', 'Causing neurological disorders', 'Making food taste better', 'Increasing calcium absorption'],
            'correct_index' => 1,
            'order' => 5,
        ]);

        // Quiz Questions - Hard (Text Answer)
        QuizQuestion::create([
            'difficulty' => 'hard',
            'question' => 'Ocean acidification primarily affects',
            'image' => 'images/Hard/Climate/acid.webp',
            'question_type' => 'text_answer',
            'answer' => 'Shells',
            'order' => 1,
        ]);

        QuizQuestion::create([
            'difficulty' => 'hard',
            'question' => 'Which species is most threatened by melting polar ice?',
            'image' => 'images/Hard/Climate/polar.webp',
            'question_type' => 'text_answer',
            'answer' => 'Polar bears',
            'order' => 2,
        ]);

        QuizQuestion::create([
            'difficulty' => 'hard',
            'question' => 'Rising sea levels primarily affect',
            'image' => 'images/Hard/Climate/risingSEA.jpg',
            'question_type' => 'text_answer',
            'answer' => 'Wetlands',
            'order' => 3,
        ]);

        QuizQuestion::create([
            'difficulty' => 'hard',
            'question' => 'Stronger typhoons and El Niño events are examples of',
            'image' => 'images/Hard/Climate/Weather.png',
            'question_type' => 'text_answer',
            'answer' => 'Extreme weather',
            'order' => 4,
        ]);

        QuizQuestion::create([
            'difficulty' => 'hard',
            'question' => 'Ocean warming causes fish to',
            'image' => 'images/Hard/Climate/migrate.jpg',
            'question_type' => 'text_answer',
            'answer' => 'Migrate',
            'order' => 5,
        ]);

        // Crossword Words - Easy
        CrosswordWord::create([
            'difficulty' => 'easy',
            'words' => ['OCEAN', 'CORALS', 'FISHES', 'WHALE', 'SHARKS'],
            'grid_size' => 10,
            'time_limit' => 600,
        ]);

        // Crossword Words - Medium
        CrosswordWord::create([
            'difficulty' => 'medium',
            'words' => ['TRENCHES', 'SAILING', 'SEAGRASS', 'SQUID', 'SARDINES', 'TURTLE', 'PLANKTON'],
            'grid_size' => 13,
            'time_limit' => 450,
        ]);

        // Crossword Words - Hard
        CrosswordWord::create([
            'difficulty' => 'hard',
            'words' => ['OVERPOPULATE', 'REJUVENATE', 'MIGRATE', 'SEAHORSE', 'EROSION', 'ATLANTIC', 'TOXIC', 'STAGHORN', 'GROOVES', 'MANGROVES'],
            'grid_size' => 15,
            'time_limit' => 300,
        ]);

        // Picword Puzzles - Easy
        PicwordPuzzle::create([
            'difficulty' => 'easy',
            'images' => ['images/4pics/easy/fish/fish1.webp', 'images/4pics/easy/fish/fish2.jpg', 'images/4pics/easy/fish/fish3.jpg', 'images/4pics/easy/fish/fish4.jpg'],
            'word' => 'FISH',
            'hints' => ['Lives in the sea', 'Caught for food', 'Part of marine ecosystem'],
            'order' => 1,
        ]);

        PicwordPuzzle::create([
            'difficulty' => 'easy',
            'images' => ['images/4pics/easy/wave/wave1.webp', 'images/4pics/easy/wave/wave2.jpg', 'images/4pics/easy/wave/wave3.gif', 'images/4pics/easy/wave/wave4.webp'],
            'word' => 'WAVE',
            'hints' => ['Found on beaches', 'Surfers love it', 'Moves back and forth'],
            'order' => 2,
        ]);

        PicwordPuzzle::create([
            'difficulty' => 'easy',
            'images' => ['images/4pics/easy/shell/shell1.png', 'images/4pics/easy/shell/shell2.webp', 'images/4pics/easy/shell/shell3.webp', 'images/4pics/easy/shell/shell4.webp'],
            'word' => 'SHELL',
            'hints' => ['Found on sand', 'Protects small creatures', 'Collectible item'],
            'order' => 3,
        ]);

        PicwordPuzzle::create([
            'difficulty' => 'easy',
            'images' => ['images/4pics/easy/seaweed/seaweed1.jpg', 'images/4pics/easy/seaweed/seaweed2.jpg', 'images/4pics/easy/seaweed/seaweed3.jpg', 'images/4pics/easy/seaweed/seaweed4.jpeg'],
            'word' => 'SEAWEED',
            'hints' => ['Green plant in ocean', 'Used in sushi', 'Provides oxygen underwater'],
            'order' => 4,
        ]);

        PicwordPuzzle::create([
            'difficulty' => 'easy',
            'images' => ['images/4pics/easy/boat/boat1.webp', 'images/4pics/easy/boat/boat2.webp', 'images/4pics/easy/boat/boat3.webp', 'images/4pics/easy/boat/boat4.jpg'],
            'word' => 'BOAT',
            'hints' => ['Floats on water', 'Used for fishing', 'Moves with paddles or motor'],
            'order' => 5,
        ]);

        // Picword Puzzles - Medium
        PicwordPuzzle::create([
            'difficulty' => 'medium',
            'images' => ['images/4pics/medium/coral/coral1.jpg', 'images/4pics/medium/coral/coral2.jpg', 'images/4pics/medium/coral/coral3.jpg', 'images/4pics/medium/coral/coral4.jpg'],
            'word' => 'CORAL',
            'hints' => ['Colorful marine habitat', 'Home to many fish', 'Threatened by bleaching'],
            'order' => 1,
        ]);

        PicwordPuzzle::create([
            'difficulty' => 'medium',
            'images' => ['images/4pics/medium/ocean/ocean1.jpg', 'images/4pics/medium/ocean/ocean2.jpg', 'images/4pics/medium/ocean/ocean3.jpg', 'images/4pics/medium/ocean/ocean4.jpg'],
            'word' => 'OCEAN',
            'hints' => ['Covers most of the Earth', 'Whales live here', 'Very deep and vast'],
            'order' => 2,
        ]);

        PicwordPuzzle::create([
            'difficulty' => 'medium',
            'images' => ['images/4pics/medium/plastic/plastic1.jpg', 'images/4pics/medium/plastic/plastic2.jpg', 'images/4pics/medium/plastic/plastic3.jpg', 'images/4pics/medium/plastic/plastic4.webp'],
            'word' => 'PLASTIC',
            'hints' => ['Pollutes the sea', 'Non-biodegradable waste', 'Harmful to sea turtles'],
            'order' => 3,
        ]);

        PicwordPuzzle::create([
            'difficulty' => 'medium',
            'images' => ['images/4pics/medium/turtle/turtle1.jpg', 'images/4pics/medium/turtle/turtle2.jpg', 'images/4pics/medium/turtle/turtle3.webp', 'images/4pics/medium/turtle/turtle4.jpg'],
            'word' => 'TURTLE',
            'hints' => ['Slow swimmer', 'Lays eggs on the beach', 'Endangered sea animal'],
            'order' => 4,
        ]);

        PicwordPuzzle::create([
            'difficulty' => 'medium',
            'images' => ['images/4pics/medium/current/current1.jpg', 'images/4pics/medium/current/current2.webp', 'images/4pics/medium/current/current3.webp', 'images/4pics/medium/current/current4.webp'],
            'word' => 'CURRENT',
            'hints' => ['Moves underwater', 'Affects ship direction', 'Powerful ocean flow'],
            'order' => 5,
        ]);

        // Picword Puzzles - Hard
        PicwordPuzzle::create([
            'difficulty' => 'hard',
            'images' => ['images/4pics/hard/overfishing/overfishing1.jpg', 'images/4pics/hard/overfishing/overfishing2.jpg', 'images/4pics/hard/overfishing/overfishing3.webp', 'images/4pics/hard/overfishing/overfishing4.jpg'],
            'word' => 'OVERFISHING',
            'hints' => ['Too many fish caught', 'Harms marine balance', 'A threat to sustainability'],
            'order' => 1,
        ]);

        PicwordPuzzle::create([
            'difficulty' => 'hard',
            'images' => ['images/4pics/hard/coralreef/coralreef1.jpg', 'images/4pics/hard/coralreef/coralreef2.jpg', 'images/4pics/hard/coralreef/coralreef3.png', 'images/4pics/hard/coralreef/coralreef4.jpg'],
            'word' => 'CORALREEF',
            'hints' => ['Underwater ecosystem', 'Home of many fish', 'Affected by bleaching'],
            'order' => 2,
        ]);

        PicwordPuzzle::create([
            'difficulty' => 'hard',
            'images' => ['images/4pics/hard/pollution/pollution1.webp', 'images/4pics/hard/pollution/pollution2.webp', 'images/4pics/hard/pollution/pollution3.jpg', 'images/4pics/hard/pollution/pollution4.webp'],
            'word' => 'POLLUTION',
            'hints' => ['Caused by waste', 'Kills marine life', 'Needs global cleanup'],
            'order' => 3,
        ]);

        PicwordPuzzle::create([
            'difficulty' => 'hard',
            'images' => ['images/4pics/hard/aquaculture/aquaculture1.webp', 'images/4pics/hard/aquaculture/aquaculture2.jpg', 'images/4pics/hard/aquaculture/aquaculture3.jpg', 'images/4pics/hard/aquaculture/aquaculture4.webp'],
            'word' => 'AQUACULTURE',
            'hints' => ['Fish farming', 'Human-managed water system', 'Alternative to overfishing'],
            'order' => 4,
        ]);

        PicwordPuzzle::create([
            'difficulty' => 'hard',
            'images' => ['images/4pics/hard/oxygen/oxygen1.jpg', 'images/4pics/hard/oxygen/oxygen2.png', 'images/4pics/hard/oxygen/oxygen3.jpg', 'images/4pics/hard/oxygen/oxygen4.jpg'],
            'word' => 'OXYGEN',
            'hints' => ['Produced by phytoplankton', 'Essential for breathing', 'Supports aquatic life'],
            'order' => 5,
        ]);
    }
}
