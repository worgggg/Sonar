@extends('layouts.app')

@section('title', 'Добавить трек')

@section('content')
    <h1>Добавить трек</h1>

    @if($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.tracks.store') }}" enctype="multipart/form-data">
        @csrf

        <div>
            <label>Исполнитель</label><br>
            <select name="artist_id" required>
                <option value="">-- выбрать --</option>
                @foreach($artists as $artist)
                    <option value="{{ $artist->id }}" @selected(old('artist_id') == $artist->id)>
                        {{ $artist->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Название трека</label><br>
            <input type="text" name="title" value="{{ old('title') }}" required>
        </div>

        <br>

        <div>
            <label>MP3 файл</label><br>
            <input type="file" name="audio" accept=".mp3,.wav,.ogg" required>
        </div>

        <br>

        <div>
            <label>Обложка (необязательно)</label><br>
            <input type="file" name="cover" accept="image/*">
        </div>

        <br>

        <button type="submit">Сохранить</button>
    </form>
@endsection
