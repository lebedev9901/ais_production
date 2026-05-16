@extends('layouts.admin')

@section('title', 'Панель администратора')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Панель администратора</h1>
        <div class="page-subtitle">
            Общая сводка по пользователям, площадкам и производственным заданиям
        </div>
    </div>

    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-link">
        Добавить пользователя
    </a>
</div>

<div class="dashboard-grid">
    <div class="stat-card">
        <div class="stat-label">Площадки</div>
        <div class="stat-value">{{ $metrics['sites'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Пользователи</div>
        <div class="stat-value">{{ $metrics['users'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Работники</div>
        <div class="stat-value">{{ $metrics['workers'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Мастера</div>
        <div class="stat-value">{{ $metrics['masters'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Всего заданий</div>
        <div class="stat-value">{{ $metrics['tasks_total'] }}</div>
    </div>

    <div class="stat-card stat-danger">
        <div class="stat-label">Просрочено</div>
        <div class="stat-value">{{ $metrics['tasks_overdue'] }}</div>
    </div>
</div>

<div class="dashboard-columns">
    <div class="panel-card">
        <div class="panel-header">
            <h2 class="section-title">Последние задания</h2>
            <a href="{{ route('admin.tasks.index') }}">Все задания</a>
        </div>

        @forelse ($latestTasks as $task)
            <div class="mini-task">
                <div>
                    <div class="mini-task-title">{{ $task->title }}</div>
                    <div class="mini-task-meta">
                        {{ $task->number }} · Мастер: {{ $task->master?->full_name ?? '—' }}
                    </div>
                </div>

                <span class="badge {{ $task->getStatusClass() }}">
                    {{ $task->getStatusLabel() }}
                </span>
            </div>
        @empty
            <div class="empty-card">
                Заданий пока нет
            </div>
        @endforelse
    </div>

    <div class="panel-card">
        <div class="panel-header">
            <h2 class="section-title">Просроченные задания</h2>
            <a href="{{ route('admin.tasks.index') }}">Все задания</a>
        </div>

        @forelse ($overdueTasks as $task)
            <div class="mini-task">
                <div>
                    <div class="mini-task-title">{{ $task->title }}</div>
                    <div class="mini-task-meta">
                        {{ $task->number }} · Работник: {{ $task->worker?->full_name ?? '—' }}
                    </div>
                </div>

                <span class="badge badge-red">
                    {{ $task->planned_at?->format('d.m H:i') }}
                </span>
            </div>
        @empty
            <div class="empty-card">
                Просроченных заданий нет
            </div>
        @endforelse
    </div>
</div>
@endsection