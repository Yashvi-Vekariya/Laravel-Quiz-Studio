<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Question;
use App\Models\Quiz;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard.index', [
            'quizCount' => Quiz::count(),
            'questionCount' => Question::count(),
            'attemptCount' => Attempt::count(),
            'averageScore' => round((float) Attempt::avg('score'), 2),
            'recentAttempts' => Attempt::with('quiz')->latest()->take(5)->get(),
            'quizzes' => Quiz::withCount(['questions', 'attempts'])->latest()->get(),
        ]);
    }
}
