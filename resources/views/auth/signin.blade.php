@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <section class="surface auth-panel" aria-labelledby="auth-title">
        <h1 id="auth-title">Регистрация</h1>

        <form class="form-stack" method="POST" action="{{ route('signin.registration') }}">
            @csrf
            <x-auth-field name="name" label="Имя" :value="old('name')" autocomplete="name" />
            <x-auth-field name="email" type="email" label="Электронная почта" :value="old('email')" autocomplete="email" />
            <x-auth-field name="password" type="password" label="Пароль" autocomplete="new-password" minlength="6" />
            <button class="button button-primary" type="submit">Зарегистрироваться</button>
        </form>
    </section>
@endsection
