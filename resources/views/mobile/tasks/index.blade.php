@extends('layouts.mobile')

@section('title', 'Мои задания')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Мои задания</h1>
        <div class="page-subtitle">
            Задания, назначенные вам
        </div>
    </div>
</div>

<div class="task-list">
    @forelse ($tasks as $task)
        <a href="{{ route('mobile.tasks.show', $task) }}" class="task-card-link">
            <div class="task-card">
                <div class="task-card-top">
                    <div class="task-number">{{ $task->number }}</div>
                    <div class="badge {{ $task->getStatusClass() }}">
                        {{ $task->getStatusLabel() }}
                    </div>
                </div>

                <div class="task-title">{{ $task->title }}</div>

                <div class="task-meta">
                    Срок: {{ $task->planned_at?->format('d.m.Y H:i') ?? '—' }}
                </div>
                @if ($task->team)
                    <div class="task-meta">
                        Команда: {{ $task->team->name }}
                    </div>
                @endif
            </div>
        </a>
    @empty
        <div class="empty-card">
            У вас пока нет назначенных заданий
        </div>
    @endforelse
</div>
@endsection