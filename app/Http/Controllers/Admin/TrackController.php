<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::with('artist')->orderBy('id', 'desc')->get();
        return view('admin.tracks.index', compact('tracks'));
    }

    public function create()
    {
        $artists = Artist::orderBy('name')->get();
        return view('admin.tracks.create', compact('artists'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'artist_id' => ['required', 'exists:artists,id'],
            'title'     => ['required', 'string', 'max:255'],
            'audio'     => ['required', 'file', 'mimes:mp3,wav,ogg', 'max:51200'], // до 50MB
            'cover'     => ['nullable', 'image', 'max:5120'], // до 5MB
        ]);

        // mp3
        $audioPath = $request->file('audio')->store('tracks', 'public');

        // cover (опционально)
        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        Track::create([
            'artist_id'  => $data['artist_id'],
            'title'      => $data['title'],
            'audio_path' => $audioPath,
            'cover_path' => $coverPath,
            'plays'      => 0,
        ]);

        return redirect()->route('admin.tracks.index')->with('success', 'Трек добавлен');
    }
}
