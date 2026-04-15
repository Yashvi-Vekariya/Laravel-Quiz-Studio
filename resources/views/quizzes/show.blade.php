@extends('layouts.app')

@section('title', $quiz->title . ' - Quiz Studio')
@section('page_title', $quiz->title)

@section('content')
<section class="quiz-hero panel">
    <div>
        <p class="eyebrow">{{ $quiz->is_published ? 'Published' : 'Draft' }}</p>
        <h2>{{ $quiz->title }}</h2>
        <p>{{ $quiz->description }}</p>
        <div class="meta-line">
            <span>{{ $quiz->questions->count() }} questions</span>
            <span>{{ $quiz->totalMarks() }} marks</span>
            <span>{{ $quiz->attempts->count() }} attempts</span>
        </div>
    </div>
    <div class="actions">
        <a class="btn btn-primary" href="{{ route('questions.create', $quiz) }}">Add Question</a>
        <a class="btn btn-outline-dark" href="{{ route('quizzes.edit', $quiz) }}">Edit Quiz</a>
        @if($quiz->is_published && $quiz->questions->isNotEmpty())
            <a class="btn btn-success" href="{{ route('attempts.start', $quiz) }}">Start Attempt</a>
        @endif
    </div>
</section>

<section class="content-grid">
    <div class="panel wide">
        <div class="panel-head">
            <div>
                <p class="eyebrow">Builder</p>
                <h2>Questions</h2>
            </div>
        </div>

        @forelse($quiz->questions as $question)
            <article class="question-card">
                <div class="question-header">
                    <span class="type-pill">{{ $question->type->label() }}</span>
                    <strong>{{ $question->marks }} marks</strong>
                </div>
                <h3>{{ $question->position }}. {!! $question->question_text !!}</h3>

                @if($question->image_path)
                    <img class="question-media" src="{{ asset('storage/'.$question->image_path) }}" alt="Question image">
                @endif

                @if($question->video_url)
                    <a class="media-link" href="{{ $question->video_url }}" target="_blank">Open video reference</a>
                @endif

                @if($question->isChoiceBased())
                    <div class="option-list">
                        @foreach($question->options as $option)
                            <span class="{{ $option->is_correct ? 'correct' : '' }}">
                                {{ $option->option_text }}
                                @if($option->image_path)
                                    <img class="option-thumb" src="{{ asset('storage/'.$option->image_path) }}" alt="Option image">
                                @endif
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="answer-key">Correct answer: {{ $question->correct_answer }}</p>
                @endif

                <div class="row-actions">
                    <a class="btn btn-sm btn-outline-dark" href="{{ route('questions.edit', [$quiz, $question]) }}">Edit</a>
                    <form method="POST" action="{{ route('questions.destroy', [$quiz, $question]) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this question?')">Delete</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <h3>No questions added</h3>
                <p>Add all five question types to demonstrate the complete assignment requirement.</p>
                <a class="btn btn-primary" href="{{ route('questions.create', $quiz) }}">Add First Question</a>
            </div>
        @endforelse
    </div>

    <div class="panel">
        <div class="panel-head compact">
            <div>
                <p class="eyebrow">Analytics</p>
                <h2>Attempts</h2>
            </div>
        </div>
        @forelse($quiz->attempts as $attempt)
            <a class="attempt-row link-row" href="{{ route('attempts.result', $attempt) }}">
                <strong>{{ $attempt->participant_name }}</strong>
                <span>{{ $attempt->submitted_at?->format('d M Y, h:i A') }}</span>
                <b>{{ $attempt->score }}/{{ $attempt->total_marks }}</b>
            </a>
        @empty
            <p class="muted">No attempts for this quiz yet.</p>
        @endforelse
    </div>
</section>
@endsection
