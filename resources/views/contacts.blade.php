@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
    <h1>Контакты</h1>
    <p><strong>Адрес:</strong> {{ $contacts['address'] }}</p>
    <p><strong>Телефон:</strong> {{ $contacts['phone'] }}</p>
    <p><strong>Email:</strong> {{ $contacts['email'] }}</p>
    <p><strong>Часы работы:</strong> {{ $contacts['hours'] }}</p>
@endsection