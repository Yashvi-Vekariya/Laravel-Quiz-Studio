@extends('layouts.app')

@section('title', 'Attempt Quiz - Quiz Studio')
@section('page_title', 'Attempt Quiz')

@section('content')
<section class="quiz-hero panel">
    <div>
        <p class="eyebrow">Candidate Attempt</p>
        <h2>{{ $quiz->title }}</h2>
        <p>{{ $quiz->description }}</p>
        <div class="meta-line">
            <span>{{ $quiz->questions->count() }} questions</span>
            <span>{{ $quiz->totalMarks() }} marks</span>
        </div>
    </div>
</section>

<form method="POST" action="{{ route('attempts.submit', $quiz) }}" class="attempt-form">
    @csrf

    <div class="panel form-panel">
        <label class="form-label">Your Name</label>
        <input class="form-control form-control-lg" name="participant_name" value="{{ old('participant_name') }}" required>
    </div>

    @foreach($quiz->questions as $question)
        <article class="panel attempt-question">
            <div class="question-header">
                <span class="type-pill">{{ $question->type->label() }}</span>
                <strong>{{ $question->marks }} marks</strong>
            </div>
            <h2>{{ $loop->iteration }}. {!! $question->question_text !!}</h2>

            @if($question->image_path)
                <img class="question-media" src="{{ asset('storage/'.$question->image_path) }}" alt="Question image">
            @endif

            @if($question->video_url)
                <div class="video-frame">
                    <iframe src="{{ $question->video_url }}" allowfullscreen></iframe>
                </div>
            @endif

            @if($question->type->value === 'multiple_choice')
                <div class="choice-list">
                    @foreach($question->options as $option)
                        <label class="choice-card">
                            <input type="checkbox" name="answers[{{ $question->id }}][]" value="{{ $option->id }}">
                            <span>
                                {{ $option->option_text }}
                                @if($option->image_path)
                                    <img class="option-thumb" src="{{ asset('storage/'.$option->image_path) }}" alt="Option image">
                                @endif
                            </span>
                        </label>
                    @endforeach
                </div>
            @elseif($question->type->needsOptions())
                <div class="choice-list">
                    @foreach($question->options as $option)
                        <label class="choice-card">
                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}">
                            <span>
                                {{ $option->option_text }}
                                @if($option->image_path)
                                    <img class="option-thumb" src="{{ asset('storage/'.$option->image_path) }}" alt="Option image">
                                @endif
                            </span>
                        </label>
                    @endforeach
                </div>
            @elseif($question->type->value === 'number_input')
                <input class="form-control form-control-lg" type="number" name="answers[{{ $question->id }}]" placeholder="Enter numeric answer">
            @else
                <input class="form-control form-control-lg" type="text" name="answers[{{ $question->id }}]" placeholder="Type your answer">
            @endif
        </article>
    @endforeach

    <div class="submit-bar">
        <button class="btn btn-success btn-lg">Submit Quiz</button>
    </div>
</form>
@endsection
