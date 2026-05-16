<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Админ')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="shell">

    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-title">АИС Производство</div>
            <div class="logo-subtitle">Администрирование</div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.users.index') }}">Пользователи</a>
            <a href="{{ route('admin.tasks.index') }}">Задания</a>
            <a href="{{ route('notifications.index') }}">Уведомления<
            @if ($unreadNotificationsCount > 0)
                <span class="nav-badge" data-notifications-count>{{ $unreadNotificationsCount }}</span>
            @endif
            </a>
        </nav>
    </aside>

    <div class="shell-main">
        @auth
            <header class="topbar">
                <div>
                    <strong>{{ auth()->user()->full_name }}</strong>
                    <div class="topbar-role">{{ auth()->user()->role }}</div>
                </div>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn-small">Выйти</button>
                </form>
            </header>
        @endauth

        <main class="content">
            @yield('content')
        </main>
    </div>

</div>
</body>
</html>