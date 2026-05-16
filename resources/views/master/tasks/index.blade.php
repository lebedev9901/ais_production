@extends('layouts.master')

@section('title', 'Задания мастера')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Задания мастера</h1>
        <div class="page-subtitle">
            Оперативное управление заданиями смены
        </div>
    </div>

    <a href="{{ route('master.tasks.create') }}" class="btn btn-primary btn-link">
        Создать задание
    </a>
</div>

@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="cards-grid">
    <div class="stat-card">
        <div class="stat-label">Всего заданий</div>
        <div class="stat-value">{{ $tasks->count() }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">В работе</div>
        <div class="stat-value">{{ $tasks->where('status', 'in_progress')->count() }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Выполнено</div>
        <div class="stat-value">{{ $tasks->where('status', 'completed_by_worker')->count() }}</div>
    </div>
</div>

<br>

<div class="table-card">
    <table class="table">
        <thead>
            <tr>
                <th>Номер</th>
                <th>Задание</th>
                <th>Статус</th>
                <th>Приоритет</th>
                <th>Работник</th>
                <th>Срок</th>
                <th>Создал</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($tasks as $task)
                <tr>
                    <td>
                        <a href="{{ route('master.tasks.show', $task) }}">
                            {{ $task->number }}
                        </a>
                    </td>
                    <td>{{ $task->title }}</td>
                <td>
                    <span class="badge {{ $task->getStatusClass() }}">
                        {{ $task->getStatusLabel() }}
                    </span>
                </td>

                <td>
                    <span class="badge {{ $task->getPriorityClass() }}">
                        {{ $task->getPriorityLabel() }}
                    </span>
                </td>
                    <td>{{ $task->worker?->full_name ?? '—' }}</td>
                    <td>{{ $task->planned_at?->format('d.m.Y H:i') ?? '—' }}</td>
                    <td>{{ $task->creator?->full_name ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Заданий пока нет</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection