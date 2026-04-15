<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class MediaUploadService
{
    public function storeQuestionImage(?UploadedFile $file): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store('questions', 'public');
    }

    public function storeOptionImage(?UploadedFile $file): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store('options', 'public');
    }
}
