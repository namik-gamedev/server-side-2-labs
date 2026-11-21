@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <h1>Новости</h1>

    @forelse ($articles as $article)
        <article>
            <h2><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h2>
            <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('d.m.Y') }}</time>
            <p>{{ \Illuminate\Support\Str::limit($article->body, 220) }}</p>
        </article>
    @empty
        <p>Статей пока нет.</p>
    @endforelse

    @if ($articles->hasPages())
        <nav aria-label="Страницы новостей">
            @if ($articles->previousPageUrl())
                <a href="{{ $articles->previousPageUrl() }}">Назад</a>
            @endif
            <span>Страница {{ $articles->currentPage() }} из {{ $articles->lastPage() }}</span>
            @if ($articles->nextPageUrl())
                <a href="{{ $articles->nextPageUrl() }}">Дальше</a>
            @endif
        </nav>
    @endif
@endsection
