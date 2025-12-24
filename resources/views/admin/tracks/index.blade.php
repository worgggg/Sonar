@extends('layouts.app')

@section('title', 'Треки')

@section('content')
    <h1>Треки</h1>

    <p>
        <a href="{{ route('admin.tracks.create') }}">+ Добавить трек</a>
    </p>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Исполнитель</th>
                <th>Название</th>
                <th>Файл</th>
                <th>Прослушивания</th>
            </tr>
        </thead>
        <tbody>
        @forelse($tracks as $track)
            <tr>
                <td>{{ $track->id }}</td>
                <td>{{ $track->artist?->name }}</td>
                <td>{{ $track->title }}</td>
                <td>
                    <a href="{{ asset('storage/'.$track->audio_path) }}" target="_blank">слушать/скачать</a>
                </td>
                <td>{{ $track->plays }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Пока нет треков</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
