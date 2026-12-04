@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <header class="page-heading feed-heading">
        <h1>Новости</h1>
        <p>Публикации учебного проекта по веб-разработке.</p>
    </header>

    @if ($featured)
        <article class="featured">
            <x-article-cover :article="$featured" :image-route="route('articles.image', $featured)" loading="eager" />
            <div class="featured-content">
                <div class="publication-meta">
                    <span>Последняя публикация</span>
                    <time datetime="{{ $featured->created_at->toDateString() }}">{{ $featured->created_at->format('d.m.Y') }}</time>
                </div>
                <h2><a href="{{ route('articles.show', $featured) }}">{{ $featured->title }}</a></h2>
                <p>{{ \Illuminate\Support\Str::limit($featured->body, 175) }}</p>
                <a class="button button-primary" href="{{ route('articles.show', $featured) }}">
                    Читать статью <span aria-hidden="true">→</span>
                </a>
            </div>
        </article>
    @endif

    @if ($articles->count() > ($featured ? 1 : 0))
        <section aria-labelledby="feed-title" class="feed-section">
            <h2 id="feed-title">{{ $featured ? 'Другие публикации' : 'Публикации' }}</h2>
            <div class="article-grid">
                @foreach ($articles as $article)
                    @continue($featured?->is($article))

                    <article class="article-card">
                        <x-article-cover :article="$article"
                            :image-route="route('articles.image', ['article' => $article, 'page' => $articles->currentPage() > 1 ? $articles->currentPage() : null])" />
                        <div class="card-content">
                            <time class="publication-date" datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('d.m.Y') }}</time>
                            <h3><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit($article->body, 145) }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @elseif (! $featured)
        <div class="surface empty-state">
            <p>На этой странице пока нет статей.</p>
            @can('create', App\Models\Article::class)
                <a class="button button-primary" href="{{ route('articles.create') }}">Создать новость</a>
            @endcan
        </div>
    @endif

    @if ($articles->hasPages())
        <nav class="pagination" aria-label="Страницы новостей">
            @if ($articles->previousPageUrl())
                <a class="button button-outline" href="{{ $articles->previousPageUrl() }}" rel="prev"><span aria-hidden="true">←</span> Назад</a>
            @endif
            <span>Страница {{ $articles->currentPage() }} из {{ $articles->lastPage() }}</span>
            @if ($articles->nextPageUrl())
                <a class="button button-outline" href="{{ $articles->nextPageUrl() }}" rel="next">Дальше <span aria-hidden="true">→</span></a>
            @endif
        </nav>
    @endif
@endsection
