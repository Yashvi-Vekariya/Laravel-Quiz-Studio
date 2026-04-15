<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Quiz;
use App\Services\QuizEvaluationService;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    public function start(Quiz $quiz)
    {
        abort_unless($quiz->is_published, 404);

        $quiz->load('questions.options');

        return view('attempts.start', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz, QuizEvaluationService $service)
    {
        abort_unless($quiz->is_published, 404);

        $data = $request->validate([
            'participant_name' => ['required', 'string', 'max:120'],
            'answers' => ['nullable', 'array'],
        ]);

        $attempt = Attempt::create([
            'quiz_id' => $quiz->id,
            'participant_name' => $data['participant_name'],
            'score' => 0,
            'total_marks' => 0,
        ]);

        $attempt = $service->evaluate($attempt, $request->input('answers', []));
        $attempt->load('quiz', 'answers.question.options');

        return redirect()->route('attempts.result', $attempt);
    }

    public function result(Attempt $attempt)
    {
        $attempt->load('quiz', 'answers.question.options');

        return view('attempts.result', compact('attempt'));
    }
}
