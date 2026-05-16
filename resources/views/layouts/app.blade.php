<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'АИС Производство')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="app">

        <header class="header">
            <div class="container header-inner">
                <div>
                    <div class="logo-title">АИС Производство</div>
                    <div class="logo-subtitle">Цифровой контур управления производством</div>
                </div>

                @auth
                    <div class="user-box">
                        <div>{{ auth()->user()->full_name }}</div>
                        <div class="user-role">{{ auth()->user()->role }}</div>
                    </div>
                @endauth
            </div>
        </header>

        <main class="main">
            <div class="container">
                @yield('content')
            </div>
        </main>

        <footer class="footer">
            <div class="container footer-inner">
                АИС Производство · MVP v1
            </div>
        </footer>

    </div>
</body>
</html>