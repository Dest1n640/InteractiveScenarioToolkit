@extends('layout')
@section('title', $post->exists ? 'Редактирование записи' : 'Новая запись')
@section('content')
    <h1>@yield('title')</h1>
    <form method="post" action="{{ $post->exists ? route('manage.posts.update', $post) : route('manage.posts.store') }}">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif
        <label for="title">Заголовок</label>
        <input id="title" type="text" name="title" value="{{ old('title', $post->title) }}" maxlength="255" required>
        <label for="body">Текст</label>
        <textarea id="body" name="body" maxlength="10000" required>{{ old('body', $post->body) }}</textarea>
        <button>Сохранить</button>
    </form>

    @if ($post->exists)
        @if ($post->published_at)
            <p><a href="{{ route('posts.show', $post) }}">Открыть опубликованную запись</a></p>
        @else
            <form method="post" action="{{ route('manage.posts.publish', $post) }}">
                @csrf
                @method('PATCH')
                <button>Опубликовать сейчас</button>
            </form>
            <form method="post" action="{{ route('manage.posts.schedule', $post) }}">
                @csrf
                @method('PATCH')
                <label for="scheduled_at">Дата и время публикации (UTC)</label>
                <input id="scheduled_at" type="datetime-local" name="scheduled_at"
                       value="{{ old('scheduled_at', $post->scheduled_at?->format('Y-m-d\TH:i')) }}" required>
                <button>Запланировать</button>
            </form>
        @endif
        @if ($post->published_at || $post->scheduled_at)
            <form method="post" action="{{ route('manage.posts.unpublish', $post) }}">
                @csrf
                @method('PATCH')
                <button>Вернуть в черновики</button>
            </form>
        @endif
        <form method="post" action="{{ route('manage.posts.destroy', $post) }}">
            @csrf
            @method('DELETE')
            <button>Удалить запись</button>
        </form>

        <h2>Комментарии на модерации</h2>
        @forelse ($pending as $comment)
            <article>
                <p class="text">{{ $comment->body }}</p>
                <form method="post" action="{{ route('manage.comments.approve', $comment) }}">
                    @csrf
                    @method('PATCH')
                    <button>Одобрить</button>
                </form>
                <form method="post" action="{{ route('manage.comments.destroy', $comment) }}">
                    @csrf
                    @method('DELETE')
                    <button>Отклонить</button>
                </form>
            </article>
        @empty
            <p>Нет комментариев на модерации.</p>
        @endforelse
    @endif
@endsection
