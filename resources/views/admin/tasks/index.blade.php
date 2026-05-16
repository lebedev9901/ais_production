@extends('layouts.admin')

@section('title', 'Производственные задания')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Производственные задания</h1>
        <div class="page-subtitle">
            Список заданий производственного контура
        </div>
    </div>

    <a href="{{ route('admin.tasks.create') }}" class="btn btn-primary btn-link">
        Создать задание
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
                <th>Номер</th>
                <th>Задание</th>
                <th>Статус</th>
                <th>Приоритет</th>
                <th>Мастер</th>
                <th>Работник</th>
                <th>Срок</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($tasks as $task)
                <tr>
                    <td>{{ $task->number }}</td>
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
                    <td>{{ $task->master?->full_name ?? '—' }}</td>
                    <td>{{ $task->worker?->full_name ?? '—' }}</td>
                    <td>{{ $task->planned_at?->format('d.m.Y H:i') ?? '—' }}</td>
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