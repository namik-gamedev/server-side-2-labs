@extends('layouts.app')

@section('title', $article->exists ? 'Редактирование новости' : 'Новая новость')

@section('content')
    <div class="reading-width">
        <a class="back-link" href="{{ $article->exists ? route('articles.show', $article) : route('articles.index') }}">
            <span aria-hidden="true">←</span> {{ $article->exists ? 'К статье' : 'К новостям' }}
        </a>

        <header class="page-heading">
            <h1>{{ $article->exists ? 'Редактирование новости' : 'Новая новость' }}</h1>
        </header>

        <form class="surface editor-form form-stack" method="POST" enctype="multipart/form-data"
            action="{{ $article->exists ? route('articles.update', $article) : route('articles.store') }}">
            @csrf
            @if ($article->exists)
                @method('PUT')
            @endif

            <div class="field">
                <label for="title">Заголовок</label>
                <input id="title" name="title" maxlength="200" required value="{{ old('title', $article->title) }}"
                    @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
                @error('title')
                    <p id="title-error" class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="body">Текст статьи</label>
                <textarea id="body" name="body" rows="10" maxlength="20000" required
                    @error('body') aria-invalid="true" aria-describedby="body-error" @enderror>{{ old('body', $article->body) }}</textarea>
                @error('body')
                    <p id="body-error" class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="image">Обложка</label>
                @if ($article->exists)
                    <x-article-cover class="editor-preview" :article="$article"
                        :image-route="route('articles.image', ['article' => $article, 'from' => 'article'])" />
                @endif
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                    aria-describedby="image-hint @error('image') image-error @enderror"
                    @error('image') aria-invalid="true" @enderror>
                <p id="image-hint" class="field-hint">JPG, PNG или WebP, до 2 МБ и 4096 пикселей по каждой стороне.
                    {{ $article->exists ? 'Оставьте поле пустым, чтобы сохранить текущую обложку.' : 'Если пропустить загрузку, появится стандартная обложка.' }}
                </p>
                @error('image')
                    <p id="image-error" class="field-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit">Сохранить</button>
                <a class="button button-plain" href="{{ $article->exists ? route('articles.show', $article) : route('articles.index') }}">Отмена</a>
            </div>
        </form>
    </div>
@endsection
