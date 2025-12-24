<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sonar')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('layouts.navigation')

    <main style="padding: 16px;">
        @yield('content')
    </main>

<div class="mini-player" id="mini-player">
    <div class="mini-player__left">
        <div class="mini-player__cover">
            <img class="mini-player__cover-img js-mp-cover" src="" alt="" />
        </div>

        <div class="mini-player__info">
            <div class="mini-player__title js-mp-title">Ничего не играет</div>
            <div class="mini-player__artist js-mp-artist"></div>
        </div>
    </div>

    <div class="mini-player__center">
        <div class="mini-player__controls">
            <button class="mp-btn js-mp-prev" type="button" aria-label="Prev">⏮</button>
            <button class="mp-btn mp-btn--play js-mp-toggle" type="button" aria-label="Play/Pause">⏸</button>
            <button class="mp-btn js-mp-next" type="button" aria-label="Next">⏭</button>

            <button class="mp-btn js-mp-like" type="button" aria-label="Like">♡</button>
        </div>

        <div class="mini-player__progress-row">
            <span class="mini-player__time js-mp-time">0:00</span>
            <input class="mini-player__progress js-mp-progress" type="range" min="0" max="1000" value="0">
            <span class="mini-player__time js-mp-duration">0:00</span>
        </div>
    </div>

    <div class="mini-player__right">
        <div class="mini-player__volume">
            <span class="mini-player__vol-ico">🔊</span>
            <input class="mini-player__volume-range js-mp-volume" type="range" min="0" max="1" step="0.01" value="1">
        </div>

        <audio class="js-mp-audio"></audio>
    </div>
</div>

</body>
</html>
