@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <div class="reading-width">
        <a class="back-link" href="{{ route('articles.index') }}"><span aria-hidden="true">←</span> К новостям</a>

        <article class="article-detail">
            <header class="page-heading">
                <time class="publication-date" datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('d.m.Y') }}</time>
                <h1>{{ $article->title }}</h1>
            </header>

            <figure class="article-figure">
                @php($imageRoute = route('articles.image', ['article' => $article, 'from' => 'article']))
                <x-article-cover :article="$article" :image-route="$imageRoute" loading="eager" />
                <figcaption><a href="{{ $imageRoute }}">Увеличить изображение <span aria-hidden="true">⤢</span></a></figcaption>
            </figure>

            <div class="article-body">{{ $article->body }}</div>
        </article>

        @canany(['update', 'delete'], $article)
            <div class="article-actions">
                @can('update', $article)
                    <a class="button button-outline" href="{{ route('articles.edit', $article) }}">Редактировать</a>
                @endcan
                @can('delete', $article)
                    <form method="POST" action="{{ route('articles.destroy', $article) }}">
                        @csrf
                        @method('DELETE')
                        <button class="button button-danger" type="submit">Удалить статью</button>
                    </form>
                @endcan
            </div>
        @endcanany
        @include('comments.list')
    </div>
@endsection
