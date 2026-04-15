@extends('layouts.app')

@section('title', 'Dashboard - Quiz Studio')
@section('page_title', 'Assessment Dashboard')

@section('content')
<section class="stats-grid">
    <div class="stat-tile">
        <span>Total Quizzes</span>
        <strong>{{ $quizCount }}</strong>
    </div>
    <div class="stat-tile">
        <span>Questions</span>
        <strong>{{ $questionCount }}</strong>
    </div>
    <div class="stat-tile">
        <span>Attempts</span>
        <strong>{{ $attemptCount }}</strong>
    </div>
    <div class="stat-tile">
        <span>Avg Score</span>
        <strong>{{ $averageScore }}</strong>
    </div>
</section>

<section class="content-grid">
    <div class="panel wide">
        <div class="panel-head">
            <div>
                <p class="eyebrow">Quiz Library</p>
                <h2>Manage Quizzes</h2>
            </div>
            <a href="{{ route('quizzes.create') }}" class="btn btn-primary">Create Quiz</a>
        </div>

        @forelse($quizzes as $quiz)
            <article class="quiz-row">
                <div>
                    <h3>{{ $quiz->title }}</h3>
                    <p>{{ Str::limit($quiz->description, 120) }}</p>
                    <div class="meta-line">
                        <span>{{ $quiz->questions_count }} questions</span>
                        <span>{{ $quiz->attempts_count }} attempts</span>
                        <span>{{ $quiz->is_published ? 'Published' : 'Draft' }}</span>
                    </div>
                </div>
                <div class="actions">
                    <a class="btn btn-outline-dark btn-sm" href="{{ route('quizzes.show', $quiz) }}">Open</a>
                    @if($quiz->is_published)
                        <a class="btn btn-success btn-sm" href="{{ route('attempts.start', $quiz) }}">Attempt</a>
                    @endif
                </div>
            </article>
        @empty
            <div class="empty-state">
                <h3>No quizzes yet</h3>
                <p>Create your first quiz and add questions across all required types.</p>
            </div>
        @endforelse
    </div>

    <div class="panel">
        <div class="panel-head compact">
            <div>
                <p class="eyebrow">Recent</p>
                <h2>Attempts</h2>
            </div>
        </div>

        @forelse($recentAttempts as $attempt)
            <div class="attempt-row">
                <strong>{{ $attempt->participant_name }}</strong>
                <span>{{ $attempt->quiz->title }}</span>
                <b>{{ $attempt->score }}/{{ $attempt->total_marks }}</b>
            </div>
        @empty
            <p class="muted">No attempts submitted yet.</p>
        @endforelse
    </div>
</section>
@endsection
