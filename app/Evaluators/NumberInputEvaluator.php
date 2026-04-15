<?php

namespace App\Evaluators;

use App\Models\Question;

class NumberInputEvaluator implements EvaluatorInterface
{
    public function evaluate(Question $question, mixed $answer): int
    {
        if ($question->correct_answer === null || $answer === null || $answer === '') {
            return 0;
        }

        return (float) $question->correct_answer === (float) $answer ? $question->marks : 0;
    }
}
