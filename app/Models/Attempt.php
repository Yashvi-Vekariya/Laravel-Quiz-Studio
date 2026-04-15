<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attempt extends Model
{
    protected $fillable = [
        'quiz_id',
        'participant_name',
        'score',
        'total_marks',
        'submitted_at',
    ];

    protected $casts = [
        'score' => 'integer',
        'total_marks' => 'integer',
        'submitted_at' => 'datetime',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    public function percentage(): float
    {
        if ($this->total_marks < 1) {
            return 0;
        }

        return round(($this->score / $this->total_marks) * 100, 2);
    }
}
