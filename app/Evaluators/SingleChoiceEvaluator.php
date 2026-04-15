<?php

namespace App\Evaluators;

use App\Models\Question;

class SingleChoiceEvaluator implements EvaluatorInterface
{
    public function evaluate(Question $question, mixed $answer): int
    {
        $correctOption = $question->options->firstWhere('is_correct', true);

        return $correctOption && (int) $answer === $correctOption->id
            ? $question->marks
            : 0;
    }
}
