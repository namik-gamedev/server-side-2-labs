@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <article>
        <h1>{{ $article->title }}</h1>
        <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('d.m.Y') }}</time>
        <p style="white-space: pre-wrap">{{ $article->body }}</p>
    </article>
    @can('update', $article)
        <p><a href="{{ route('articles.edit', $article) }}">Редактировать</a></p>
    @endcan
    @can('delete', $article)
        <form method="POST" action="{{ route('articles.destroy', $article) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Удалить статью</button>
        </form>
    @endcan
    @include('comments.list')
@endsection
