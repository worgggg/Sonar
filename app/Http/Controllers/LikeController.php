<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function index(Request $request)
    {
        $ids = $request->user()
            ->likes()
            ->pluck('tracks.id')
            ->map(fn ($v) => (string)$v)
            ->values();

        return response()->json(['ids' => $ids]);
    }

    public function toggle(Request $request, Track $track)
    {
        $user = $request->user();

        $exists = $user->likes()->where('tracks.id', $track->id)->exists();

        if ($exists) {
            $user->likes()->detach($track->id);
            $liked = false;
        } else {
            $user->likes()->attach($track->id);
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'track_id' => (string)$track->id,
        ]);
    }
}
