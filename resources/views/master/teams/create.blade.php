@extends('layouts.master')

@section('title', 'Создать команду')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Создать команду</h1>
        <div class="page-subtitle">
            Сформируйте бригаду из работников площадки
        </div>
    </div>

    <a href="{{ route('master.teams.index') }}" class="btn btn-dark btn-link">
        Назад
    </a>
</div>

@if ($errors->any())
    <div class="alert-error">
        {{ $errors->first() }}
    </div>
@endif

<div class="form-card">
    <form method="POST" action="{{ route('master.teams.store') }}">
        @csrf

        <div class="form-group">
            <label class="label">Название команды</label>
            <input class="input" type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label class="label">Описание</label>
            <textarea class="input textarea" name="description">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label class="label">Работники</label>

            <div class="checkbox-list">
                @foreach ($workers as $worker)
                    <label class="checkbox-item">
                        <input
                            type="checkbox"
                            name="workers[]"
                            value="{{ $worker->id }}"
                            @checked(in_array($worker->id, old('workers', [])))
                        >

                        <span>{{ $worker->full_name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <button class="btn btn-primary">
            Создать команду
        </button>
    </form>
</div>
@endsection