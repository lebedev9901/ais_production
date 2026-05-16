<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Мастер')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="shell">

    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-title">АИС Производство</div>
            <div class="logo-subtitle">Контур мастера</div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('master.dashboard') }}">Dashboard</a>
            <a href="{{ route('master.tasks.index') }}">Задания</a>
            <a href="{{ route('master.tasks.create') }}">Создать задание</a>
            <a href="{{ route('notifications.index') }}">Уведомления
                @if ($unreadNotificationsCount > 0)
                    <span class="nav-badge" data-notifications-count>{{ $unreadNotificationsCount }}</span>
                @endif
            </a>
            <a href="{{ route('master.workers.stats') }}">Работники</a>
            <a href="{{ route('master.tasks.board') }}">Доска</a>
            <a href="{{ route('master.teams.index') }}">Команды</a>
        </nav>
    </aside>

    <div class="shell-main">
        <header class="topbar">
            <div>
                <strong>{{ auth()->user()->full_name }}</strong>
                <div class="topbar-role">{{ auth()->user()->site?->name }}</div>
            </div>

            <form method="POST" action="{{ route('master.logout') }}">
                @csrf
                <button class="btn-small">Выйти</button>
            </form>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </div>

</div>
</body>
</html>