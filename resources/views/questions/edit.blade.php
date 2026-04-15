@extends('layouts.app')

@section('title', 'Edit Question - Quiz Studio')
@section('page_title', 'Edit Question')

@section('content')
<form class="panel form-panel question-builder" method="POST" action="{{ route('questions.update', [$quiz, $question]) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('questions.form', ['question' => $question])
</form>
@endsection

@push('scripts')
<script src="{{ asset('js/question-builder.js') }}"></script>
@endpush
