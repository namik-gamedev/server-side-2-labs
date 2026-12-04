@extends('layouts.app')

@section('title', 'Галерея')

@section('content')
    <figure class="gallery-frame">
        <img src="{{ asset('images/'.$item['full_image']) }}" alt="{{ $item['name'] }}">
        <figcaption>{{ $item['desc'] }}</figcaption>
    </figure>
    <p><a class="back-link" href="{{ route('home') }}">← Назад на главную</a></p>
@endsection
