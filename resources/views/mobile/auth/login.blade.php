@extends('layouts.app')

@section('title', 'Вход работника')

@section('content')
<div class="auth-page">

    <div class="auth-card">

        <h1 class="auth-title">
            АИС Производство
        </h1>

        <div class="auth-subtitle">
            Вход работника
        </div>

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('mobile.login.post') }}">
            @csrf

            <div class="form-group">
                <label class="label">
                    Табельный номер
                </label>

                <input
                    type="text"
                    name="personnel_number"
                    class="input"
                    value="{{ old('personnel_number') }}"
                    placeholder="Например: 1001"
                    required
                >
            </div>

            <div class="form-group">
                <label class="label">
                    PIN
                </label>

                <input
                    type="password"
                    name="pin"
                    class="input"
                    placeholder="Введите PIN"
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