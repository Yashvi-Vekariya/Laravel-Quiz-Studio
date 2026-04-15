<?php

namespace App\Enums;

enum QuestionType: string
{
    case Binary = 'binary';
    case SingleChoice = 'single_choice';
    case MultipleChoice = 'multiple_choice';
    case NumberInput = 'number_input';
    case TextInput = 'text_input';

    public function label(): string
    {
        return match ($this) {
            self::Binary => 'Binary',
            self::SingleChoice => 'Single Choice',
            self::MultipleChoice => 'Multiple Choice',
            self::NumberInput => 'Number Input',
            self::TextInput => 'Text Input',
        };
    }

    public function needsOptions(): bool
    {
        return in_array($this, [
            self::Binary,
            self::SingleChoice,
            self::MultipleChoice,
        ], true);
    }
}
