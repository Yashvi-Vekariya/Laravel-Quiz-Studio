<?php

namespace App\Services;

use App\Factories\QuestionEvaluatorFactory;
use App\Models\Answer;
use App\Models\Attempt;
use App\Models\Question;
use Illuminate\Support\Carbon;

class QuizEvaluationService
{
    public function __construct(private readonly QuestionEvaluatorFactory $factory)
    {
    }

    public function evaluate(Attempt $attempt, array $submittedAnswers): Attempt
    {
        $questions = Question::query()
            ->with('options')
            ->where('quiz_id', $attempt->quiz_id)
            ->get();

        $score = 0;
        $totalMarks = (int) $questions->sum('marks');

        foreach ($questions as $question) {
            $answer = $submittedAnswers[$question->id] ?? null;
            $marksAwarded = $this->factory->make($question->type)->evaluate($question, $answer);
            $score += $marksAwarded;

            Answer::create([
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'answer' => is_array($answer) ? array_values($answer) : [$answer],
                'is_correct' => $marksAwarded === $question->marks,
                'marks_awarded' => $marksAwarded,
            ]);
        }

        $attempt->update([
            'score' => $score,
            'total_marks' => $totalMarks,
            'submitted_at' => Carbon::now(),
        ]);

        return $attempt->refresh();
    }
}
