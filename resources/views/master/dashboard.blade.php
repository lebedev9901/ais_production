@extends('layouts.master')

@section('title', 'Панель мастера')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Панель мастера</h1>
        <div class="page-subtitle">
            Оперативная сводка по заданиям смены
        </div>
    </div>

    <a href="{{ route('master.tasks.create') }}" class="btn btn-primary btn-link">
        Создать задание
    </a>
</div>

<div class="dashboard-grid">
    <div class="stat-card">
        <div class="stat-label">Всего заданий</div>
        <div class="stat-value">{{ $metrics['total'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">В работе</div>
        <div class="stat-value">{{ $metrics['in_progress'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Выполнено работником</div>
        <div class="stat-value">{{ $metrics['completed'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Закрыто</div>
        <div class="stat-value">{{ $metrics['closed'] }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Возвраты</div>
        <div class="stat-value">{{ $metrics['returned'] }}</div>
    </div>

    <div class="stat-card stat-danger">
        <div class="stat-label">Просрочено</div>
        <div class="stat-value">{{ $metrics['overdue'] }}</div>
    </div>
</div>

<div class="dashboard-columns">
    <div class="panel-card">
        <div class="panel-header">
            <h2 class="section-title">Просроченные задания</h2>
            <a href="{{ route('master.tasks.index') }}">Все задания</a>
        </div>

        @forelse ($overdueTasks as $task)
            <a href="{{ route('master.tasks.show', $task) }}" class="mini-task">
                <div>
                    <div class="mini-task-title">{{ $task->title }}</div>
                    <div class="mini-task-meta">
                        {{ $task->number }} · {{ $task->worker?->full_name ?? 'Работник не назначен' }}
                    </div>
                </div>

                <span class="badge badge-red">
                    {{ $task->planned_at?->format('d.m H:i') }}
                </span>
            </a>
        @empty
            <div class="empty-card">
                Просроченных заданий нет
            </div>
        @endforelse
    </div>

    <div class="panel-card">
        <div class="panel-header">
            <h2 class="section-title">Сейчас в работе</h2>
            <a href="{{ route('master.tasks.index') }}">Все задания</a>
        </div>

        @forelse ($activeTasks as $task)
            <a href="{{ route('master.tasks.show', $task) }}" class="mini-task">
                <div>
                    <div class="mini-task-title">{{ $task->title }}</div>
                    <div class="mini-task-meta">
                        {{ $task->number }} · {{ $task->worker?->full_name ?? 'Работник не назначен' }}
                    </div>
                </div>

                <span class="badge {{ $task->getStatusClass() }}">
                    {{ $task->getStatusLabel() }}
                </span>
            </a>
        @empty
            <div class="empty-card">
                Сейчас нет заданий в работе
            </div>
        @endforelse
    </div>
</div>
@endsection