@extends('layouts.admin')

@section('title', 'Создать задание')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Создать задание</h1>
        <div class="page-subtitle">
            Создание производственного задания
        </div>
    </div>

    <a href="{{ route('admin.tasks.index') }}" class="btn btn-dark btn-link">
        Назад
    </a>
</div>

@if ($errors->any())
    <div class="alert-error">
        {{ $errors->first() }}
    </div>
@endif

<div class="form-card">
    <form method="POST" action="{{ route('admin.tasks.store') }}">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label class="label">Название задания</label>
                <input class="input" type="text" name="title" value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
                <label class="label">Приоритет</label>
                <select class="input" name="priority" required>
                    <option value="normal">Обычный</option>
                    <option value="low">Низкий</option>
                    <option value="high">Высокий</option>
                    <option value="urgent">Срочный</option>
                </select>
            </div>

            <div class="form-group">
                <label class="label">Мастер</label>
                <select class="input" name="master_id">
                    <option value="">Не назначен</option>
                    @foreach ($masters as $master)
                        <option value="{{ $master->id }}">
                            {{ $master->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="label">Работник</label>
                <select class="input" name="worker_id">
                    <option value="">Не назначен</option>
                    @foreach ($workers as $worker)
                        <option value="{{ $worker->id }}">
                            {{ $worker->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="label">Плановый срок</label>
                <input class="input" type="datetime-local" name="planned_at" value="{{ old('planned_at') }}">
            </div>
        </div>

        <div class="form-group">
            <label class="label">Описание</label>
            <textarea class="input textarea" name="description">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Создать задание
        </button>
    </form>
</div>
@endsection