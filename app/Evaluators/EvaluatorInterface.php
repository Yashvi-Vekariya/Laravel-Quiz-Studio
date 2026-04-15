<?php

namespace App\Evaluators;

use App\Models\Question;

interface EvaluatorInterface
{
    public function evaluate(Question $question, mixed $answer): int;
}
