@extends('layouts.master')

@section('title', 'Статистика работников')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Статистика работников</h1>
        <div class="page-subtitle">
            Производственная активность работников площадки
        </div>
    </div>
</div>

<div class="table-card">
    <table class="table">
        <thead>
            <tr>
                <th>Работник</th>
                <th>Всего</th>
                <th>В работе</th>
                <th>Выполнено</th>
                <th>Закрыто</th>
                <th>Среднее время</th>
                <th>Возвраты</th>
                <th>Просрочено</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($workers as $row)
                <tr>
                    <td>{{ $row['worker']->full_name }}</td>
                    <td>{{ $row['total'] }}</td>
                    <td>{{ $row['in_progress'] }}</td>
                    <td>{{ $row['completed'] }}</td>
                    <td>{{ $row['closed'] }}</td>
                    <td>
                        @if ($row['avg_duration'])
                            {{ intdiv($row['avg_duration'], 60) }} ч {{ $row['avg_duration'] % 60 }} мин
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $row['returned'] > 0 ? 'badge-red' : 'badge-gray' }}">
                            {{ $row['returned'] }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $row['overdue'] > 0 ? 'badge-red' : 'badge-gray' }}">
                            {{ $row['overdue'] }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Работников пока нет</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection