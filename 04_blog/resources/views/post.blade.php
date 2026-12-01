@extends('layout')
@section('title', $post->title)
@section('content')
    <h1>{{ $post->title }}</h1>
    <p class="text">{{ $post->body }}</p>

    <h2>Комментарии</h2>
    @forelse ($comments as $comment)
        <p class="text">{{ $comment->body }}</p>
    @empty
        <p>Пока нет комментариев.</p>
    @endforelse

    <form method="post" action="{{ route('comments.store', $post) }}">
        @csrf
        <label for="comment">Новый комментарий</label>
        <textarea id="comment" name="body" maxlength="2000" required>{{ old('body') }}</textarea>
        <button>Отправить на модерацию</button>
    </form>
@endsection
