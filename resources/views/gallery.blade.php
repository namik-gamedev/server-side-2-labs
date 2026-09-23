@extends('layouts.app')

@section('title', 'Галерея')

@section('content')

    <img src="{{ asset('images/' . $item['full_image']) }}" style="max-width: 100%;">

    <p><a href="{{ route('home') }}">← Назад на главную</a></p>
@endsection