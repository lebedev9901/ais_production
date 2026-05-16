@extends('layouts.master')

@section('title', 'Команды')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Команды</h1>
        <div class="page-subtitle">
            Бригады и группы работников площадки
        </div>
    </div>

    <a href="{{ route('master.teams.create') }}" class="btn btn-primary btn-link">
        Создать команду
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
                <th>Команда</th>
                <th>Описание</th>
                <th>Работники</th>
                <th>Статус</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($teams as $team)
                <tr>
                    <td>{{ $team->name }}</td>
                    <td>{{ $team->description ?? '—' }}</td>
                    <td>
                        @foreach ($team->workers as $worker)
                            <span class="badge badge-blue">
                                {{ $worker->full_name }}
                            </span>
                        @endforeach
                    </td>
                    <td>
                        @if ($team->is_active)
                            <span class="badge badge-green">Активна</span>
                        @else
                            <span class="badge badge-gray">Отключена</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Команд пока нет</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection