<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Работник')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="mobile-app">

    <header class="mobile-header">
        <div>
            <div class="logo-title">АИС Производство</div>
            <div class="logo-subtitle">{{ auth()->user()->full_name ?? '' }}</div>
        </div>

        @auth
            <form method="POST" action="{{ route('mobile.logout') }}">
                @csrf
                <button class="btn-small">Выйти</button>
            </form>
        @endauth
    </header>

    <main class="mobile-content">
        @yield('content')
    </main>

    @auth
        <nav class="bottom-nav bottom-nav-3">
            <a href="{{ route('mobile.dashboard') }}">Главная</a>
            <a href="{{ route('mobile.tasks.index') }}">Задания</a>
            <a href="{{ route('notifications.index') }}">Уведомления
                @if ($unreadNotificationsCount > 0)
                    <span class="nav-badge nav-badge-mobile" data-notifications-count>{{ $unreadNotificationsCount }}</span>
                @endif
            </a>
        </nav>
    @endauth

</div>
</body>
</html>