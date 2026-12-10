<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Artist;

class ArtistController extends Controller
{
    public function readAll() {
        $artists = Artist::with('songs')->get();

        return response()->json([
            'message' => 'Artist list',
            'artists' => $artists
        ],200);
    }
    public function readOne($id) {
        $artist = Artist::with('songs')->find($id);

        if (!$artist) {
            return response()->json([
                'message' => 'Artist not found'
            ],404);
        }

        return response()->json([
            'message' => 'Artist found',
            'artist' => $artist
        ],200);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:artists,name',
            'birth_date' => 'required|date_format:Y-m-d'
        ]);
        $artist = Artist::create($data);
        $artist->refresh();

        return response()->json([
            'message' => 'Artist created successfully',
            'artist' => $artist
        ]);
    }

    public function update(Request $request, $id) {
        $artist = Artist::find($id);

        if (!$artist) {
            return response()->json([
                'message' => 'Artist not found'
            ],404);
        }

        $data = $request->validate([
            'name' => [
                'required','string','max:255',
                Rule::unique('artists','name')->ignore($artist->id)
            ],
            'birth_date' => 'required|date_format:Y-m-d'
        ]);

        $artist->update($data);

        return response()->json([
            'message' => 'Artist updated successfully',
            'artist' => $artist
        ],200);
    }

    public function toggleActive($id) {
        $artist = Artist::find($id);

        if (!$artist) {
            return response()->json([
                'message'=>'Artist not found'
            ],404);
        }

        $artist->update([
            'is_active' => !$artist->is_active
        ]);

        return response()->json([
            'message' => $artist->is_active
                ? 'Artist activated successfully'
                : 'Artist deactivated successfully',
            'artist' => $artist
        ],200);
    }

    public function delete($id) {
        $artist = Artist::find($id);

        if (!$artist) {
            return response()->json([
                'message' => 'Artist not found'
            ],404);
        }

        if ($artist->songs()->exists()) {
            return response()->json([
                'message' => 'Cannot delete an artist that has songs'
            ],409);
        }

        $artist->delete();


        return response()->json([
            'message' => 'Artist deleted successfully'
        ]);

    }
}
