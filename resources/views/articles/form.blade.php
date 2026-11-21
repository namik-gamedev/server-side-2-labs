@extends('layouts.app')

@section('title', $article->exists ? 'Редактирование новости' : 'Новая новость')

@section('content')
    <h1>{{ $article->exists ? 'Редактирование новости' : 'Новая новость' }}</h1>

    <form method="POST" action="{{ $article->exists ? route('articles.update', $article) : route('articles.store') }}">
        @csrf
        @if ($article->exists)
            @method('PUT')
        @endif
        <p>
            <label for="title">Заголовок</label><br>
            <input id="title" name="title" maxlength="200" required value="{{ old('title', $article->title) }}">
            @error('title')
                <span role="alert">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label for="body">Текст статьи</label><br>
            <textarea id="body" name="body" rows="10" cols="66" maxlength="20000" required>{{ old('body', $article->body) }}</textarea>
            @error('body')
                <span role="alert">{{ $message }}</span>
            @enderror
        </p>
        <button type="submit">Сохранить</button>
    </form>
@endsection
