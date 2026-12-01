@extends('layout')
@section('title', 'Блог')
@section('content')
    <h1>Блог</h1>
    @forelse ($posts as $post)
        <p><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></p>
    @empty
        <p>Пока нет опубликованных записей.</p>
    @endforelse
@endsection
