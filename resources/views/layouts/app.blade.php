@php
    $liveNewsEnabled = config('broadcasting.default') === 'pusher' && filled(config('broadcasting.connections.pusher.key'));
@endphp
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Новости') — Веб-практика</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/comments.css') }}">
    @if ($liveNewsEnabled)
        @vite('resources/js/app.js')
    @endif
</head>
<body>
    <a class="skip-link" href="#main-content">К содержанию</a>

    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">&lt;/&gt;</span>
                <span>Веб-практика</span>
            </a>

            <nav class="site-nav" aria-label="Главное меню">
                <a href="{{ route('home') }}" @if (request()->routeIs('home', 'articles.*', 'gallery')) aria-current="page" @endif>Новости</a>
                <a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>О нас</a>
                <a href="{{ route('contacts') }}" @if (request()->routeIs('contacts')) aria-current="page" @endif>Контакты</a>
            </nav>

            <div class="header-actions">
                @auth
                    @can('create', App\Models\Article::class)
                        <a class="button button-primary" href="{{ route('articles.create') }}">Создать новость</a>
                    @endcan
                    @can('moderate-comments')
                        <a class="button button-plain" href="{{ route('moderation.index') }}">Модерация</a>
                    @endcan
                    @include('notifications.menu')
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="button button-plain" type="submit">Выйти</button>
                    </form>
                @else
                    <a class="button button-plain" href="{{ route('login') }}">Войти</a>
                    <a class="button button-outline" href="{{ route('signin') }}">Регистрация</a>
                @endauth
            </div>
        </div>
    </header>

    <main id="main-content" class="container site-main" tabindex="-1">
        @if (session('status'))
            <p class="notice" role="status">{{ session('status') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span>Гусейнов Намик Девранович</span>
            <span>Московский Политех · 251-321</span>
        </div>
    </footer>
    @if ($liveNewsEnabled)
        <div id="new-article-notice"
             data-key="{{ config('broadcasting.connections.pusher.key') }}"
             data-cluster="{{ config('broadcasting.connections.pusher.options.cluster') }}"></div>
    @endif
</body>
</html>
