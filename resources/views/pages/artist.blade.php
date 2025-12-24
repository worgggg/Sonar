@extends('layouts.app')

@section('title', 'Исполнитель')

@section('content')
    <h1>Страница исполнителя</h1>
    <p>Slug: <b>{{ $slug }}</b></p>
    <p>Тут будет список треков исполнителя.</p>
@endsection
