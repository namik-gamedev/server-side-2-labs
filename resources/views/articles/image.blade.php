@extends('layouts.app')

@section('title', 'Изображение — '.$title)

@section('content')
    <a class="back-link" href="{{ $backUrl }}"><span aria-hidden="true">←</span> {{ $backLabel }}</a>
    <header class="page-heading gallery-heading">
        <h1>{{ $title }}</h1>
        <a class="button button-outline" href="{{ $imageUrl }}">Открыть оригинал <span aria-hidden="true">↗</span></a>
    </header>
    <figure class="gallery-frame">
        <img src="{{ $imageUrl }}" alt="Иллюстрация к статье «{{ $title }}»">
    </figure>
@endsection
