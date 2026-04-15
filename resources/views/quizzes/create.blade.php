@extends('layouts.app')

@section('title', 'Create Quiz - Quiz Studio')
@section('page_title', 'Create Quiz')

@section('content')
<form class="panel form-panel" method="POST" action="{{ route('quizzes.store') }}">
    @csrf
    @include('quizzes.form', ['quiz' => null])
</form>
@endsection
