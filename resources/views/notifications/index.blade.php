@extends(
    auth()->user()->role === 'master'
        ? 'layouts.master'
        : (auth()->user()->role === 'worker'
            ? 'layouts.mobile'
            : 'layouts.admin')
)

@section('title', 'Уведомления')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Уведомления</h1>
        <div class="page-subtitle">
            События и изменения по заданиям
        </div>
    </div>

    <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button class="btn btn-dark btn-link">
            Прочитать все
        </button>
    </form>
</div>

@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="notifications-list">
    @forelse ($notifications as $notification)
        <form method="POST" action="{{ route('notifications.read', $notification) }}">
            @csrf

            <button class="notification-item {{ $notification->is_read ? 'is-read' : '' }}">
                <div>
                    <div class="notification-title">
                        {{ $notification->title }}
                    </div>

                    <div class="notification-message">
                        {{ $notification->message }}
                    </div>

                    <div class="notification-time">
                        {{ $notification->created_at->format('d.m.Y H:i') }}
                    </div>
                </div>

                @if (! $notification->is_read)
                    <span class="notification-dot"></span>
                @endif
            </button>
        </form>
    @empty
        <div class="empty-card">
            Уведомлений пока нет
        </div>
    @endforelse
</div>
@endsection