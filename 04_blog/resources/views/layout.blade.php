<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Учебный блог</title>
    <style>
        body { max-width: 46rem; margin: 2rem auto; padding: 0 1rem; font: 1rem/1.5 system-ui, sans-serif; }
        nav a { margin-right: 1rem; }
        label, textarea { display: block; }
        textarea, input[type="text"] { box-sizing: border-box; width: 100%; }
        textarea { min-height: 7rem; }
        form { margin: .75rem 0; }
        .text { white-space: pre-wrap; overflow-wrap: anywhere; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('home') }}">Блог</a>
        <a href="{{ route('manage.posts.index') }}">Управление</a>
    </nav>
    <main>
        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <ul role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        @yield('content')
    </main>
</body>
</html>
