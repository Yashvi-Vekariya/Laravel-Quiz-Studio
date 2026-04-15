<?php

namespace App\Evaluators;

use App\Models\Question;

class TextInputEvaluator implements EvaluatorInterface
{
    public function evaluate(Question $question, mixed $answer): int
    {
        $expected = $this->normalize($question->correct_answer);
        $submitted = $this->normalize((string) $answer);

        return $expected !== '' && $expected === $submitted ? $question->marks : 0;
    }

    private function normalize(?string $value): string
    {
        return mb_strtolower(trim((string) $value));
    }
}
