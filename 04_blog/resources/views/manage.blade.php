@extends('layout')
@section('title', 'Управление записями')
@section('content')
    <h1>Управление записями</h1>
    <p><a href="{{ route('manage.posts.create') }}">Создать запись</a></p>
    <ul>
        @forelse ($posts as $post)
            <li>
                <a href="{{ route('manage.posts.edit', $post) }}">{{ $post->title }}</a>
                @if ($post->published_at)
                    — опубликовано
                @elseif ($post->scheduled_at)
                    — запланировано на {{ $post->scheduled_at->format('d.m.Y H:i') }} UTC
                @else
                    — черновик
                @endif
            </li>
        @empty
            <li>Записей пока нет.</li>
        @endforelse
    </ul>
@endsection
