@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    <section class="comments" aria-labelledby="moderation-title">
        <h1 id="moderation-title">Модерация комментариев</h1>
        @forelse ($comments as $comment)
            <article class="comment-card">
                <p class="comment-meta"><strong>{{ $comment->user->name }}</strong> к статье <a href="{{ route('articles.show', $comment->article) }}">{{ $comment->article->title }}</a></p>
                <p class="comment-body">{{ $comment->body }}</p>
                <div class="comment-actions">
                    <form method="POST" action="{{ route('moderation.approve', $comment) }}">
                        @csrf
                        @method('PATCH')
                        <button class="comment-primary" type="submit">Одобрить</button>
                    </form>
                    <form method="POST" action="{{ route('moderation.reject', $comment) }}">
                        @csrf
                        @method('DELETE')
                        <button class="comment-danger" type="submit">Отклонить</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="comments-empty">Нет комментариев на проверке.</p>
        @endforelse
    </section>
@endsection
