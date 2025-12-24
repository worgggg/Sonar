@extends('layouts.app')

@section('title', 'Исполнители')

@section('content')
<h1>Исполнители</h1>

<p>
    <a href="{{ route('admin.artists.create') }}">+ Добавить исполнителя</a>
</p>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<ul>
@forelse($artists as $artist)
    <li>{{ $artist->name }} ({{ $artist->slug }})</li>
@empty
    <li>Исполнителей нет</li>
@endforelse
</ul>
@endsection
