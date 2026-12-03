<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/comments.css') }}">
    <title>@yield('title', 'Мой сайт')</title>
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
            <a href="{{ route('signin') }}">Регистрация</a>
            <a href="{{ route('articles.create') }}">Создать новость</a>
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
</body>

</html>