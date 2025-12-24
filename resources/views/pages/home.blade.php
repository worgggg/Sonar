@extends('layouts.app')

@section('title', 'Главная')

@section('content')
  <div class="page">
    <h1 class="page__title">Треки</h1>

    <div class="tracks-grid">
      @foreach ($tracks as $track)
        <article
          class="track-card js-play"
          role="button"
          tabindex="0"
          data-track-id="{{ $track->id }}"
          data-title="{{ $track->title }}"
          data-artist="{{ $track->artist?->name }}"
          data-src="{{ asset('storage/'.$track->audio_path) }}"
          data-cover="{{ $track->cover_path ? asset('storage/'.$track->cover_path) : '' }}"
          data-duration="{{ $track->duration ?? '' }}"
        >
          <div class="track-card__cover">
            @if ($track->cover_path)
              <img
                class="track-card__img"
                src="{{ asset('storage/'.$track->cover_path) }}"
                alt="{{ $track->title }}"
                loading="lazy"
              />
            @else
              <div class="track-card__placeholder"></div>
            @endif
          </div>

          <div class="track-card__meta">
            <div class="track-card__title" title="{{ $track->title }}">
              {{ $track->title }}
            </div>
            <div class="track-card__artist" title="{{ $track->artist?->name }}">
              {{ $track->artist?->name }}
            </div>
          </div>

          <div class="track-card__time js-track-duration" data-src="{{ asset('storage/'.$track->audio_path) }}">--:--</div>
          </div>
        </article>
      @endforeach
    </div>
@endsection
