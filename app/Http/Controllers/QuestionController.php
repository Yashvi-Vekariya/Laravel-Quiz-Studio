<?php

namespace App\Http\Controllers;

use App\Enums\QuestionType;
use App\Models\Question;
use App\Models\Quiz;
use App\Services\MediaUploadService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    public function create(Quiz $quiz)
    {
        return view('questions.create', [
            'quiz' => $quiz,
            'types' => QuestionType::cases(),
        ]);
    }

    public function store(Request $request, Quiz $quiz, MediaUploadService $media)
    {
        $data = $this->validated($request);
        $type = QuestionType::from($data['type']);

        $question = $quiz->questions()->create([
            'question_text' => $data['question_text'],
            'type' => $type,
            'marks' => $data['marks'],
            'position' => (int) $quiz->questions()->max('position') + 1,
            'image_path' => $media->storeQuestionImage($request->file('image')),
            'video_url' => $data['video_url'] ?? null,
            'correct_answer' => $type->needsOptions() ? null : ($data['correct_answer'] ?? null),
        ]);

        $this->syncOptions($question, $request, $media);

        return redirect()->route('quizzes.show', $quiz)->with('status', 'Question added successfully.');
    }

    public function edit(Quiz $quiz, Question $question)
    {
        $question->load('options');

        return view('questions.edit', [
            'quiz' => $quiz,
            'question' => $question,
            'types' => QuestionType::cases(),
        ]);
    }

    public function update(Request $request, Quiz $quiz, Question $question, MediaUploadService $media)
    {
        $data = $this->validated($request);
        $type = QuestionType::from($data['type']);

        $payload = [
            'question_text' => $data['question_text'],
            'type' => $type,
            'marks' => $data['marks'],
            'video_url' => $data['video_url'] ?? null,
            'correct_answer' => $type->needsOptions() ? null : ($data['correct_answer'] ?? null),
        ];

        if ($request->hasFile('image')) {
            $payload['image_path'] = $media->storeQuestionImage($request->file('image'));
        }

        $question->update($payload);
        $question->options()->delete();
        $this->syncOptions($question, $request, $media);

        return redirect()->route('quizzes.show', $quiz)->with('status', 'Question updated successfully.');
    }

    public function destroy(Quiz $quiz, Question $question)
    {
        $question->delete();

        return redirect()->route('quizzes.show', $quiz)->with('status', 'Question removed successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'question_text' => ['required', 'string'],
            'type' => ['required', Rule::enum(QuestionType::class)],
            'marks' => ['required', 'integer', 'min:1', 'max:100'],
            'image' => ['nullable', 'image', 'max:2048'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'correct_answer' => ['nullable', 'string', 'max:255'],
            'options' => ['nullable', 'array'],
            'options.*.text' => ['nullable', 'string', 'max:500'],
            'options.*.image' => ['nullable', 'image', 'max:2048'],
            'correct_options' => ['nullable', 'array'],
        ]);
    }

    private function syncOptions(Question $question, Request $request, MediaUploadService $media): void
    {
        if (! $question->type->needsOptions()) {
            return;
        }

        $options = collect($request->input('options', []))
            ->filter(fn ($option, $index) => filled($option['text'] ?? null) || $request->hasFile("options.$index.image"))
            ->values();

        foreach ($options as $index => $option) {
            $question->options()->create([
                'option_text' => $option['text'] ?? null,
                'image_path' => $media->storeOptionImage($request->file("options.$index.image")),
                'is_correct' => in_array((string) $index, (array) $request->input('correct_options', []), true),
                'position' => $index + 1,
            ]);
        }
    }
}
