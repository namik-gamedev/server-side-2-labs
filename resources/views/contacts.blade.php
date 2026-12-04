@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
    <div class="reading-width">
        <header class="page-heading">
            <h1>Контакты</h1>
        </header>

        <dl class="contact-grid">
            <div class="surface">
                <dt>Адрес</dt>
                <dd>{{ $contacts['address'] }}</dd>
            </div>
            <div class="surface">
                <dt>Телефон</dt>
                <dd><a href="tel:{{ preg_replace('/[^+0-9]/', '', $contacts['phone']) }}">{{ $contacts['phone'] }}</a></dd>
            </div>
            <div class="surface">
                <dt>Электронная почта</dt>
                <dd><a href="mailto:{{ $contacts['email'] }}">{{ $contacts['email'] }}</a></dd>
            </div>
            <div class="surface">
                <dt>Часы работы</dt>
                <dd>{{ $contacts['hours'] }}</dd>
            </div>
        </dl>
    </div>
@endsection
