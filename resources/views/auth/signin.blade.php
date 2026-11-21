@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <h1>Регистрация</h1>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('signin.registration') }}" method="POST">
        @csrf

        <div style="margin-bottom: 10px;">
            <label for="name">Имя:</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </div>

        <div style="margin-bottom: 10px;">
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </div>

        <div style="margin-bottom: 10px;">
            <label for="password">Пароль:</label><br>
            <input type="password" id="password" name="password" autocomplete="new-password">
        </div>

        <div style="margin-bottom: 10px;">
            <label for="password_confirmation">Повторите пароль:</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
        </div>

        <button type="submit">Зарегистрироваться</button>
    </form>
@endsection