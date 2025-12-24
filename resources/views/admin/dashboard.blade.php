@extends('layouts.app')

@section('title', 'Админка')

@section('content')
    <h1>Админка</h1>

    <p>
        <a href="{{ route('admin.artists.index') }}">Исполнители</a> |
        <a href="{{ route('admin.tracks.index') }}">Треки</a>
    </p>

    <p>Добро пожаловать в админ-панель.</p>
@endsection
