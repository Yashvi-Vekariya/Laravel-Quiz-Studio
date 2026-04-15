<?php

namespace App\Evaluators;

use App\Models\Question;

class MultipleChoiceEvaluator implements EvaluatorInterface
{
    public function evaluate(Question $question, mixed $answer): int
    {
        $submitted = collect((array) $answer)->map(fn ($id) => (int) $id)->sort()->values()->all();
        $correct = $question->options
            ->where('is_correct', true)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        return $submitted === $correct ? $question->marks : 0;
    }
}
