@extends('layouts.app')

@section('title', 'Quiz Result - Quiz Studio')
@section('page_title', 'Quiz Result')

@section('content')
<section class="result-hero panel">
    <div>
        <p class="eyebrow">{{ $attempt->quiz->title }}</p>
        <h2>{{ $attempt->participant_name }}</h2>
        <p>Submitted {{ $attempt->submitted_at?->format('d M Y, h:i A') }}</p>
    </div>
    <div class="score-circle">
        <strong>{{ $attempt->score }}/{{ $attempt->total_marks }}</strong>
        <span>{{ $attempt->percentage() }}%</span>
    </div>
</section>

<section class="panel">
    <div class="panel-head">
        <div>
            <p class="eyebrow">Review</p>
            <h2>Answer Breakdown</h2>
        </div>
        <a class="btn btn-outline-dark" href="{{ route('quizzes.show', $attempt->quiz) }}">Back to Quiz</a>
    </div>

    @foreach($attempt->answers as $answer)
        <article class="review-row {{ $answer->is_correct ? 'is-correct' : 'is-wrong' }}">
            <div>
                <h3>{!! $answer->question->question_text !!}</h3>
                <p>{{ $answer->is_correct ? 'Correct' : 'Incorrect' }} · {{ $answer->marks_awarded }}/{{ $answer->question->marks }} marks</p>
            </div>
            <span>{{ $answer->is_correct ? 'Passed' : 'Needs review' }}</span>
        </article>
    @endforeach
</section>
@endsection
