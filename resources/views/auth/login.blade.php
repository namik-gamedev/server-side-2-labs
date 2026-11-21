@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <h1>Вход</h1>
    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <p>
            <label for="email">Email</label><br>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
            @error('email')
                <span role="alert">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label for="password">Пароль</label><br>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')
                <span role="alert">{{ $message }}</span>
            @enderror
        </p>
        <button type="submit">Войти</button>
    </form>
@endsection
