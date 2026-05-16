@extends('layouts.mobile')

@section('title', $task->number)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $task->number }}</h1>
        <div class="page-subtitle">
            {{ $task->title }}
        </div>
    </div>

    <a href="{{ route('mobile.tasks.index') }}" class="btn btn-dark btn-link">
        Назад
    </a>
</div>

@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert-error">
        {{ $errors->first() }}
    </div>
@endif

<div class="task-detail-card">
    <div class="detail-row">
        <div class="detail-label">Статус</div>
        <span class="badge {{ $task->getStatusClass() }}">
            {{ $task->getStatusLabel() }}
        </span>
    </div>

    <div class="detail-row">
        <div class="detail-label">Приоритет</div>
        <div class="detail-value">
            <span class="badge {{ $task->getPriorityClass() }}">
                {{ $task->getPriorityLabel() }}
            </span>
        </div>
    </div>

    <div class="detail-row">
        <div class="detail-label">Плановый срок</div>
        <div class="detail-value">{{ $task->planned_at?->format('d.m.Y H:i') ?? '—' }}</div>
    </div>

    <div class="detail-row">
        <div class="detail-label">Начато</div>
        <div class="detail-value">{{ $task->started_at?->format('d.m.Y H:i') ?? '—' }}</div>
    </div>

    <div class="detail-row">
        <div class="detail-label">Завершено</div>
        <div class="detail-value">{{ $task->completed_at?->format('d.m.Y H:i') ?? '—' }}</div>
    </div>

    @if ($task->description)
        <div class="detail-description">
            <div class="detail-label">Описание</div>
            <div class="detail-text">{{ $task->description }}</div>
        </div>
    @endif
</div>

    <div class="task-actions">
        @if ($task->status === 'assigned_to_worker')
            <form method="POST" action="{{ route('mobile.tasks.start', $task) }}">
                @csrf
                <button class="btn btn-primary">
                    Начать работу
                </button>
            </form>
        @endif
        <div class="form-card" style="margin-top: 22px;">
            <h2 class="section-title">Добавить фото / файл</h2>

            <form method="POST" action="{{ route('mobile.tasks.attachments.store', $task) }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="label">Тип вложения</label>
                    <select class="input" name="type" required>
                        <option value="photo">Фото</option>
                        <option value="before">До выполнения</option>
                        <option value="after">После выполнения</option>
                        <option value="defect">Дефект / проблема</option>
                        <option value="document">Документ</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="label">Файл</label>
                    <input class="input" type="file" name="file" required>
                </div>

                <div class="form-group">
                    <label class="label">Комментарий</label>
                    <textarea class="input textarea" name="comment"></textarea>
                </div>

                <button class="btn btn-primary">
                    Загрузить
                </button>
            </form>
        </div>
        <div class="history-card">
            <h2 class="section-title">Вложения</h2>

            <div class="attachments-grid">
                @forelse ($task->attachments as $attachment)
                    <div class="attachment-card">
                        <a href="{{ $attachment->getUrl() }}" target="_blank">
                            <img src="{{ $attachment->getUrl() }}" alt="Вложение">
                        </a>

                        <div class="attachment-meta">
                            <strong>{{ $attachment->type }}</strong>
                            <div>{{ $attachment->user?->full_name ?? '—' }}</div>
                            <div>{{ $attachment->created_at->format('d.m.Y H:i') }}</div>
                            @if ($attachment->comment)
                                <div>{{ $attachment->comment }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-card">
                        Вложений пока нет
                    </div>
                @endforelse
            </div>
        </div>

        <div class="history-card">
    <h2 class="section-title">
        Комментарии
    </h2>

    <form
        method="POST"
        action="{{ route('tasks.comments.store', $task) }}"
        class="comment-form"
    >
        @csrf

        <div class="form-group">
            <textarea
                name="message"
                class="input textarea"
                placeholder="Введите комментарий..."
                required
            ></textarea>
        </div>

        <button class="btn btn-primary">
            Отправить
        </button>
    </form>

    <div class="comments-list">

        @forelse ($task->comments->sortByDesc('created_at') as $comment)

            <div class="comment-card">

                <div class="comment-top">
                    <strong>
                        {{ $comment->user?->full_name ?? 'Система' }}
                    </strong>

                    <span>
                        {{ $comment->created_at->format('d.m.Y H:i') }}
                    </span>
                </div>

                <div class="comment-message">
                    {{ $comment->message }}
                </div>

            </div>

        @empty

            <div class="empty-card">
                Комментариев пока нет
            </div>

        @endforelse

    </div>
</div>

        <div class="history-card">
    <h2 class="section-title">Активность задания</h2>

    <div class="timeline">
        @forelse ($activities as $activity)
            <div class="timeline-item">
                <div class="timeline-dot timeline-dot-{{ $activity['type'] }}"></div>

                <div class="timeline-content">
                    <div class="timeline-top">
                        <strong>{{ $activity['title'] }}</strong>
                        <span>{{ $activity['date']->format('d.m.Y H:i') }}</span>
                    </div>

                    <div class="timeline-meta">
                        Пользователь: {{ $activity['user'] }}
                    </div>

                    <div class="timeline-meta">
                        {{ $activity['meta'] }}
                    </div>

                    @if (! empty($activity['url']))
                        <div class="timeline-meta">
                            <a href="{{ $activity['url'] }}" target="_blank">
                                Открыть вложение
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-card">
                Активности пока нет
            </div>
        @endforelse
    </div>
</div>

    @if ($task->status === 'in_progress')
        <form method="POST" action="{{ route('mobile.tasks.complete', $task) }}">
            @csrf
            <button class="btn btn-success">
                Завершить работу
            </button>
        </form>
    @endif
</div>
@endsection