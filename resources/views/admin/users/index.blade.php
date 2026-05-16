@extends('layouts.admin')

@section('title', 'Пользователи')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Пользователи</h1>
        <div class="page-subtitle">
            Управление пользователями системы
        </div>
    </div>

    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-link">
        Добавить пользователя
    </a>
</div>

@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="table-card">
    <table class="table">
        <thead>
            <tr>
                <th>ФИО</th>
                <th>Роль</th>
                <th>Площадка</th>
                <th>Табельный</th>
                <th>Логин</th>
                <th>Статус</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->full_name }}</td>
                    <td>{{ $user->role }}</td>
                    <td>{{ $user->site?->name ?? '—' }}</td>
                    <td>{{ $user->personnel_number ?? '—' }}</td>
                    <td>{{ $user->login ?? '—' }}</td>
                    <td>
                        @if ($user->is_active)
                            <span class="badge badge-success">Активен</span>
                        @else
                            <span class="badge badge-danger">Отключён</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection