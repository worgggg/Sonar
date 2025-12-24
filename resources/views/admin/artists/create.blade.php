@extends('layouts.app')

@section('title', 'Добавить исполнителя')

@section('content')
<h1>Добавить исполнителя</h1>

<form method="POST" action="{{ route('admin.artists.store') }}">
    @csrf

    <div>
        <label>Имя исполнителя</label><br>
        <input type="text" name="name" required>
    </div>

    <br>

    <button type="submit">Сохранить</button>
</form>
@endsection
