<?php

namespace App\Factories;

use App\Enums\QuestionType;
use App\Evaluators\BinaryEvaluator;
use App\Evaluators\EvaluatorInterface;
use App\Evaluators\MultipleChoiceEvaluator;
use App\Evaluators\NumberInputEvaluator;
use App\Evaluators\SingleChoiceEvaluator;
use App\Evaluators\TextInputEvaluator;
use InvalidArgumentException;

class QuestionEvaluatorFactory
{
    public function make(QuestionType|string $type): EvaluatorInterface
    {
        $type = $type instanceof QuestionType ? $type : QuestionType::from($type);

        return match ($type) {
            QuestionType::Binary => new BinaryEvaluator(),
            QuestionType::SingleChoice => new SingleChoiceEvaluator(),
            QuestionType::MultipleChoice => new MultipleChoiceEvaluator(),
            QuestionType::NumberInput => new NumberInputEvaluator(),
            QuestionType::TextInput => new TextInputEvaluator(),
            default => throw new InvalidArgumentException('Unsupported question type.'),
        };
    }
}
