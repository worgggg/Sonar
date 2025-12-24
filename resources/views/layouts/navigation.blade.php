<nav style="padding:12px;border-bottom:1px solid #ddd;">
    <a href="{{ route('home') }}">Главная</a> |
    <a href="{{ route('charts') }}">Чарты</a> |
    <a href="{{ route('my-music') }}">Моя музыка</a> |
    <a href="{{ route('playlists') }}">Плейлисты</a> |
    <a href="{{ route('player.fullscreen') }}">Плеер</a> |
    <a href="{{ route('account') }}">Аккаунт</a> |
    <a href="{{ route('settings') }}">Настройки</a> |
    @auth
    @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}">Админка</a>
    @endif
@endauth

    <span style="margin-left:16px;"></span>

    @auth
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit">Выйти</button>
        </form>
    @else
        <a href="{{ route('login') }}">Вход</a> |
        <a href="{{ route('register') }}">Регистрация</a>
    @endauth
</nav>
