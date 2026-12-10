<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;

class FavoriteController extends Controller
{
    // Only the favorites of the logged in user
    public function readAll() {
        $favorites = Favorite::with('song.artist')
            ->where('user_id', auth('api')->id())
            ->get();

        return response()->json([
            'message' => 'Favorite list',
            'favorites' => $favorites
        ],200);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'song_id' => 'required|integer|exists:songs,id',
        ]);

        // The user comes from the token
        $data['user_id'] = auth('api')->id();

        $favorite = Favorite::where('user_id', $data['user_id'])
            ->where('song_id', $data['song_id'])
            ->first();

        if ($favorite) {
            return response()->json([
                'message' => 'Song is already in favorites'
            ],409);
        }

        $favorite = Favorite::create($data);

        return response()->json([
            'message' => 'Song added to favorites',
            'favorite' => $favorite->load('song.artist')
        ],201);
    }

    // Uses the song id
    public function delete($song_id) {
        $favorite = Favorite::where('user_id', auth('api')->id())
            ->where('song_id', $song_id)
            ->first();

        if (!$favorite) {
            return response()->json([
                'message' => 'Song is not in favorites'
            ],404);
        }

        $favorite->delete();

        return response()->json([
            'message' => 'Song removed from favorites'
        ],200);
    }
}
