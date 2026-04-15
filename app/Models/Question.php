<?php

namespace App\Models;

use App\Enums\QuestionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'quiz_id',
        'question_text',
        'type',
        'marks',
        'position',
        'image_path',
        'video_url',
        'correct_answer',
    ];

    protected $casts = [
        'marks' => 'integer',
        'position' => 'integer',
        'type' => QuestionType::class,
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(Option::class)->orderBy('position');
    }

    public function isChoiceBased(): bool
    {
        return $this->type->needsOptions();
    }
}
