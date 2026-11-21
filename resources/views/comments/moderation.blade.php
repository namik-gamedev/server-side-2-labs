@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    <h1>Модерация комментариев</h1>
    @forelse ($comments as $comment)
        <article>
            <p><strong>{{ $comment->user->name }}</strong> к статье <a href="{{ route('articles.show', $comment->article) }}">{{ $comment->article->title }}</a></p>
            <p style="white-space: pre-wrap">{{ $comment->body }}</p>
            <form method="POST" action="{{ route('moderation.approve', $comment) }}" style="display: inline">
                @csrf
                @method('PATCH')
                <button type="submit">Одобрить</button>
            </form>
            <form method="POST" action="{{ route('moderation.reject', $comment) }}" style="display: inline">
                @csrf
                @method('DELETE')
                <button type="submit">Отклонить</button>
            </form>
        </article>
    @empty
        <p>Нет комментариев на проверке.</p>
    @endforelse
@endsection
