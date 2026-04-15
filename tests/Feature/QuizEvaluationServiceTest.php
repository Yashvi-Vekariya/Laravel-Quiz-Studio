<?php

namespace Tests\Feature;

use App\Enums\QuestionType;
use App\Factories\QuestionEvaluatorFactory;
use App\Models\Attempt;
use App\Models\Quiz;
use App\Services\QuizEvaluationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizEvaluationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_scores_all_question_types_correctly(): void
    {
        $quiz = Quiz::create([
            'title' => 'Evaluation Test',
            'is_published' => true,
        ]);

        $single = $quiz->questions()->create([
            'question_text' => 'Pick A',
            'type' => QuestionType::SingleChoice,
            'marks' => 2,
            'position' => 1,
        ]);
        $wrongSingle = $single->options()->create(['option_text' => 'B', 'is_correct' => false, 'position' => 1]);
        $rightSingle = $single->options()->create(['option_text' => 'A', 'is_correct' => true, 'position' => 2]);

        $multiple = $quiz->questions()->create([
            'question_text' => 'Pick A and C',
            'type' => QuestionType::MultipleChoice,
            'marks' => 3,
            'position' => 2,
        ]);
        $multiA = $multiple->options()->create(['option_text' => 'A', 'is_correct' => true, 'position' => 1]);
        $multiple->options()->create(['option_text' => 'B', 'is_correct' => false, 'position' => 2]);
        $multiC = $multiple->options()->create(['option_text' => 'C', 'is_correct' => true, 'position' => 3]);

        $number = $quiz->questions()->create([
            'question_text' => '2 + 2',
            'type' => QuestionType::NumberInput,
            'marks' => 1,
            'position' => 3,
            'correct_answer' => '4',
        ]);

        $text = $quiz->questions()->create([
            'question_text' => 'Framework',
            'type' => QuestionType::TextInput,
            'marks' => 1,
            'position' => 4,
            'correct_answer' => 'Laravel',
        ]);

        $attempt = Attempt::create([
            'quiz_id' => $quiz->id,
            'participant_name' => 'Candidate',
        ]);

        $service = new QuizEvaluationService(new QuestionEvaluatorFactory());
        $result = $service->evaluate($attempt, [
            $single->id => $rightSingle->id,
            $multiple->id => [$multiC->id, $multiA->id],
            $number->id => '4',
            $text->id => ' laravel ',
        ]);

        $this->assertSame(7, $result->score);
        $this->assertSame(7, $result->total_marks);
        $this->assertDatabaseCount('answers', 4);
        $this->assertNotEquals($wrongSingle->id, $rightSingle->id);
    }
}
