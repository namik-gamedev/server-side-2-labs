@extends('layouts.app')

@section('title', 'Новости')

@section('content')
    <h1>Новости</h1>

    @forelse ($articles as $article)
        <article>
            <h2>{{ $article->title }}</h2>
            <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('d.m.Y') }}</time>
            <p>{{ \Illuminate\Support\Str::limit($article->body, 220) }}</p>
        </article>
    @empty
        <p>Статей пока нет.</p>
    @endforelse
@endsection
