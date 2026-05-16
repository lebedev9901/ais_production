@extends('layouts.admin')

@section('title', 'Создать пользователя')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Создать пользователя</h1>
        <div class="page-subtitle">
            Добавление работника, мастера или администратора
        </div>
    </div>

    <a href="{{ route('admin.users.index') }}" class="btn btn-dark btn-link">
        Назад
    </a>
</div>

@if ($errors->any())
    <div class="alert-error">
        {{ $errors->first() }}
    </div>
@endif

<div class="form-card">
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label class="label">Площадка</label>
                <select name="site_id" class="input" required>
                    <option value="">Выберите площадку</option>
                    @foreach ($sites as $site)
                        <option value="{{ $site->id }}" @selected(old('site_id') == $site->id)>
                            {{ $site->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="label">Роль</label>
                <select name="role" class="input" required>
                    <option value="worker">Работник</option>
                    <option value="master">Мастер</option>
                    <option value="site_manager">Руководитель площадки</option>
                    <option value="storekeeper">Кладовщик</option>
                    <option value="quality_control">ОТК</option>
                    <option value="admin">Администратор</option>
                    <option value="global_manager">Глобальный руководитель</option>
                </select>
            </div>

            <div class="form-group">
                <label class="label">ФИО</label>
                <input class="input" type="text" name="full_name" value="{{ old('full_name') }}" required>
            </div>

            <div class="form-group">
                <label class="label">Табельный номер</label>
                <input class="input" type="text" name="personnel_number" value="{{ old('personnel_number') }}">
            </div>

            <div class="form-group">
                <label class="label">Логин</label>
                <input class="input" type="text" name="login" value="{{ old('login') }}">
            </div>

            <div class="form-group">
                <label class="label">Пароль</label>
                <input class="input" type="password" name="password">
            </div>

            <div class="form-group">
                <label class="label">PIN</label>
                <input class="input" type="text" name="pin">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            Создать пользователя
        </button>
    </form>
</div>
@endsection