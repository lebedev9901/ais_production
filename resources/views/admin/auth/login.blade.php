@extends('layouts.app')

@section('title', 'Вход администратора')

@section('content')
<div class="auth-page">
    <div class="auth-card">

        <h1 class="auth-title">Вход администратора</h1>
        <div class="auth-subtitle">
            Панель управления АИС «Производство»
        </div>

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf

            <div class="form-group">
                <label class="label">Логин</label>
                <input
                    class="input"
                    type="text"
                    name="login"
                    value="{{ old('login') }}"
                    placeholder="admin"
                    required
                >
            </div>

            <div class="form-group">
                <label class="label">Пароль</label>
                <input
                    class="input"
                    type="password"
                    name="password"
                    placeholder="••••••••"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Войти
            </button>
        </form>

    </div>
</div>
@endsection