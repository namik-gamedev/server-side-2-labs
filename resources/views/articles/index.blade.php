@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <h1>Новости</h1>

    <div class="news-list">
        @forelse ($articles as $article)
            <article class="news-item">
                <x-article-cover :article="$article"
                    :image-route="route('articles.image', ['article' => $article, 'page' => $articles->currentPage() > 1 ? $articles->currentPage() : null])" />
                <div>
                    <h2><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h2>
                    <time class="publication-date" datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('d.m.Y') }}</time>
                    <p>{{ \Illuminate\Support\Str::limit($article->body, 220) }}</p>
                </div>
            </article>
        @empty
            <p>Статей пока нет.</p>
        @endforelse
    </div>

    @if ($articles->hasPages())
        <nav class="pagination" aria-label="Страницы новостей">
            @if ($articles->previousPageUrl())
                <a class="button button-outline" href="{{ $articles->previousPageUrl() }}" rel="prev">← Назад</a>
            @endif
            <span>Страница {{ $articles->currentPage() }} из {{ $articles->lastPage() }}</span>
            @if ($articles->nextPageUrl())
                <a class="button button-outline" href="{{ $articles->nextPageUrl() }}" rel="next">Дальше →</a>
            @endif
        </nav>
    @endif
@endsection
