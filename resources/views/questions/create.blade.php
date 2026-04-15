@extends('layouts.app')

@section('title', 'Add Question - Quiz Studio')
@section('page_title', 'Add Question')

@section('content')
<form class="panel form-panel question-builder" method="POST" action="{{ route('questions.store', $quiz) }}" enctype="multipart/form-data">
    @csrf
    @include('questions.form', ['question' => null])
</form>
@endsection

@push('scripts')
<script src="{{ asset('js/question-builder.js') }}"></script>
@endpush
