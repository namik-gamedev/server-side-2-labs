@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <x-auth-panel title="Вход">
        <form class="form-stack" method="POST" action="{{ route('login.submit') }}">
            @csrf
            <x-auth-field name="email" label="Электронная почта" type="email" :value="old('email')" autocomplete="username" />
            <x-auth-field name="password" label="Пароль" type="password" autocomplete="current-password" />
            <button class="button button-primary" type="submit">Войти</button>
        </form>

        <p class="auth-link">Нет аккаунта? <a href="{{ route('signin') }}">Зарегистрироваться</a></p>
    </x-auth-panel>
@endsection
