<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Laravel Quiz Studio')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/quiz-studio.css') }}" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">Q</span>
            <span>Quiz Studio</span>
        </a>
        <nav class="nav-list">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('quizzes.create') }}">Create Quiz</a>
        </nav>
        <div class="sidebar-note">
            Laravel assessment build with extensible evaluators and media-ready questions.
        </div>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <div>
                <p class="eyebrow">Wozku Evaluation Assignment</p>
                <h1>@yield('page_title', 'Quiz Studio')</h1>
            </div>
            <a class="btn btn-dark" href="{{ route('quizzes.create') }}">New Quiz</a>
        </div>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix these fields:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
