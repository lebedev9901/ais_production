@extends('layouts.master')

@section('title', 'Доска заданий')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Доска заданий</h1>
        <div class="page-subtitle">
            Производственный поток по статусам
        </div>
    </div>

    <a href="{{ route('master.tasks.create') }}" class="btn btn-primary btn-link">
        Создать задание
    </a>
</div>

<div class="kanban-board" >
    @foreach ($columns as $status => $label)

    <div class="kanban-column">

        <div class="kanban-column-header">
            <span>{{ $label }}</span>

            <strong data-kanban-count>
                {{ $groupedTasks[$status]->count() }}
            </strong>
        </div>

        <div
            class="kanban-cards"
            data-kanban-column
            data-status="{{ $status }}"
        >

           @foreach ($groupedTasks[$status] as $task)

    <a
        href="{{ route('master.tasks.show', $task) }}"
        class="kanban-card"
        data-task-id="{{ $task->id }}"
    >
        <div class="kanban-card-top">
            <span>{{ $task->number }}</span>

            <span class="badge {{ $task->getPriorityClass() }}">
                {{ $task->getPriorityLabel() }}
            </span>
        </div>

        <div class="kanban-card-title">
            {{ $task->title }}
        </div>

        <div class="kanban-card-meta">
            Работник: {{ $task->worker?->full_name ?? '—' }}
        </div>
    </a>

@endforeach

<div
    class="kanban-empty"
    data-kanban-empty>
    Нет заданий
</div>

        </div>

    </div>

@endforeach
</div>
@endsection