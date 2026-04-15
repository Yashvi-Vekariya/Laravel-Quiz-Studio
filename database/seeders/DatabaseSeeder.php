<?php

namespace Database\Seeders;

use App\Enums\QuestionType;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $quiz = Quiz::create([
            'title' => 'Wozku Laravel Assessment Quiz',
            'description' => 'A complete sample quiz covering all five required question types, evaluator strategies, and media-ready question fields.',
            'is_published' => true,
        ]);

        $binary = $quiz->questions()->create([
            'question_text' => 'Laravel migrations are used to version-control database schema changes.',
            'type' => QuestionType::Binary,
            'marks' => 1,
            'position' => 1,
        ]);
        $binary->options()->createMany([
            ['option_text' => 'True', 'is_correct' => true, 'position' => 1],
            ['option_text' => 'False', 'is_correct' => false, 'position' => 2],
        ]);

        $single = $quiz->questions()->create([
            'question_text' => 'Which Laravel layer is best suited for reusable business logic?',
            'type' => QuestionType::SingleChoice,
            'marks' => 2,
            'position' => 2,
        ]);
        $single->options()->createMany([
            ['option_text' => 'Blade view', 'is_correct' => false, 'position' => 1],
            ['option_text' => 'Service class', 'is_correct' => true, 'position' => 2],
            ['option_text' => 'CSS file', 'is_correct' => false, 'position' => 3],
        ]);

        $multiple = $quiz->questions()->create([
            'question_text' => 'Select the patterns used in this quiz evaluation module.',
            'type' => QuestionType::MultipleChoice,
            'marks' => 3,
            'position' => 3,
        ]);
        $multiple->options()->createMany([
            ['option_text' => 'Strategy Pattern', 'is_correct' => true, 'position' => 1],
            ['option_text' => 'Factory Pattern', 'is_correct' => true, 'position' => 2],
            ['option_text' => 'Hardcoded controller scoring', 'is_correct' => false, 'position' => 3],
            ['option_text' => 'Service Layer', 'is_correct' => true, 'position' => 4],
        ]);

        $quiz->questions()->create([
            'question_text' => 'What is 12 * 8?',
            'type' => QuestionType::NumberInput,
            'marks' => 2,
            'position' => 4,
            'correct_answer' => '96',
        ]);

        $quiz->questions()->create([
            'question_text' => 'Type the framework used for this assignment.',
            'type' => QuestionType::TextInput,
            'marks' => 2,
            'position' => 5,
            'correct_answer' => 'Laravel',
        ]);
    }
}
