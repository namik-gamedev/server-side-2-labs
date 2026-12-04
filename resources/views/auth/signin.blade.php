@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <x-auth-panel title="Регистрация">
        <form class="form-stack" action="{{ route('signin.registration') }}" method="POST">
            @csrf
            <x-auth-field name="name" label="Имя" :value="old('name')" autocomplete="name" />
            <x-auth-field name="email" label="Электронная почта" type="email" :value="old('email')" autocomplete="username" />
            <x-auth-field name="password" label="Пароль" type="password" autocomplete="new-password" minlength="8" />
            <x-auth-field name="password_confirmation" label="Повторите пароль" type="password" autocomplete="new-password" />
            <button class="button button-primary" type="submit">Зарегистрироваться</button>
        </form>

        <p class="auth-link">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
    </x-auth-panel>
@endsection
