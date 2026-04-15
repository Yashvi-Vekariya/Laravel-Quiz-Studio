@extends('layouts.app')

@section('title', 'Edit Quiz - Quiz Studio')
@section('page_title', 'Edit Quiz')

@section('content')
<form class="panel form-panel" method="POST" action="{{ route('quizzes.update', $quiz) }}">
    @csrf
    @method('PUT')
    @include('quizzes.form', ['quiz' => $quiz])
</form>
@endsection
