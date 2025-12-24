<?php

namespace App\Http\Controllers;

use App\Models\Track;

class PageController extends Controller
{
    public function home()
    {
        $tracks = Track::with('artist')->orderByDesc('id')->get();
        return view('pages.home', compact('tracks'));
    }

    public function myMusic()
    {
        $tracks = auth()->user()
            ->likes()
            ->with('artist')
            ->orderByDesc('tracks.id')
            ->get();
    
        return view('pages.my-music', compact('tracks'));
    }
    

    public function charts()
    {
        return view('pages.charts');
    }

    public function account()
    {
        return view('pages.account');
    }

    public function playlists()
    {
        return view('pages.playlists');
    }

    public function settings()
    {
        return view('pages.settings');
    }

    public function player()
    {
        return view('pages.player');
    }

    public function artist(string $slug)
    {
        return view('pages.artist', compact('slug'));
    }
}
