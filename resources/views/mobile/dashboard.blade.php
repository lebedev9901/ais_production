@extends('layouts.mobile')

@section('title', 'Панель мастера')

@section('content')
    <h1>Мои задания</h1>

    <p>
        Работник: {{ auth()->user()->full_name }}
    </p>

    <form method="POST" action="{{ route('mobile.logout') }}">
        @csrf
        <button type="submit">Выйти</button>
    </form>
@endsection