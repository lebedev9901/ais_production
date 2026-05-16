@extends('layouts.app')

@section('title', 'Вход мастера')

@section('content')
<div class="auth-page">

    <div class="auth-card">

        <h1 class="auth-title">
            Вход мастера
        </h1>

        <div class="auth-subtitle">
            Производственный контур мастера
        </div>

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('master.login.post') }}">
            @csrf

            <div class="form-group">
                <label class="label">
                    Логин
                </label>

                <input
                    type="text"
                    name="login"
                    class="input"
                    value="{{ old('login') }}"
                    placeholder="Введите логин"
                    required
                >
            </div>

            <div class="form-group">
                <label class="label">
                    Пароль
                </label>

                <input
                    type="password"
                    name="password"
                    class="input"
                    placeholder="Введите пароль"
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