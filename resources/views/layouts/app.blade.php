@php
    $liveNewsEnabled = config('broadcasting.default') === 'pusher' && filled(config('broadcasting.connections.pusher.key'));
@endphp
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/comments.css') }}">
    <title>@yield('title', 'Мой сайт')</title>
    @if ($liveNewsEnabled)
        @vite('resources/js/app.js')
    @endif
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background: #2c3e50;
            padding: 15px 30px;
        }

        header nav a {
            color: #fff;
            text-decoration: none;
            margin-right: 20px;
        }

        header nav a:hover {
            text-decoration: underline;
        }

        .notification-menu {
            display: inline-block;
            position: relative;
            margin: 0 1rem 0.5rem 0;
            color: #fff;
        }

        .notification-menu summary {
            cursor: pointer;
        }

        .notification-menu ul {
            position: absolute;
            z-index: 2;
            min-width: 12rem;
            margin: 0.5rem 0 0;
            padding: 0.6rem 0.9rem;
            list-style: none;
            background: #fff;
            color: #222;
            border: 1px solid #64748b;
            border-radius: 0.25rem;
        }

        .notification-menu li + li {
            margin-top: 0.5rem;
        }

        main {
            flex: 1;
            padding: 30px;
        }

        footer {
            background: #ecf0f1;
            padding: 15px 30px;
            text-align: center;
        }
    </style>
</head>

<body>
    <header>
        <nav>
            <a href="{{ route('home') }}">Главная</a>
            <a href="{{ route('about') }}">О нас</a>
            <a href="{{ route('contacts') }}">Контакты</a>
            @auth
                @can('create', App\Models\Article::class)
                    <a href="{{ route('articles.create') }}">Создать новость</a>
                @endcan
                @can('moderate-comments')
                    <a href="{{ route('moderation.index') }}">Модерация</a>
                @endcan
                @include('notifications.menu')
                <form method="POST" action="{{ route('logout') }}" style="display: inline">
                    @csrf
                    <button type="submit">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}">Войти</a>
                <a href="{{ route('signin') }}">Регистрация</a>
            @endauth
        </nav>
    </header>

    <main>
        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif
        @yield('content')
    </main>

    <footer>
        Гусейнов Намик Девранович, 251-321
    </footer>
    @if ($liveNewsEnabled)
        <div id="new-article-notice"
             data-key="{{ config('broadcasting.connections.pusher.key') }}"
             data-cluster="{{ config('broadcasting.connections.pusher.options.cluster') }}"></div>
    @endif
</body>

</html>