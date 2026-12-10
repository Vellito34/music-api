<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Song;

class SongController extends Controller
{
    public function uploadFiles(Request $request, $id) {
        $song = Song::find($id);

        if (!$song) {
            return response()->json([
                'message' => 'Song not found'
            ],404);
        }

        $request->validate([
            'photo' => 'required_without:audio|image|max:2048',
            'audio' => 'required_without:photo|mimes:mp3,mpga|max:20480'
        ]);

        if ($request->hasFile('photo')) {
            if ($song->photo) {
                Storage::disk('public')->delete($song->photo);
            }
            $song->photo = $request->file('photo')->store('photos','public');
        }

        if ($request->hasFile('audio')) {
            if ($song->audio) {
                Storage::disk('public')->delete($song->audio);
            }
            $song->audio = $request->file('audio')->store('audio', 'public');
        }

        $song->save();

        return response()->json([
            'message' => 'Files uploaded successfully',
            'song' => $song->load('artist')
        ],200);
    }

    public function readAll() {
        $songs = Song::with('artist')->get();

        return response()->json([
            'message' => 'Song list',
            'songs' => $songs
        ],200);
    }

    public function sortByDuration($order) {
        if ($order !== 'asc' && $order !== 'desc') {
            return response()->json([
                'message'=>'Order must be asc or desc'
            ],400);
        }

        $songs = Song::with('artist')->orderBy('duration', $order)->get();

        return response()->json([
            'message' => 'Songs sorted in ' . $order . ' order',
            'songs' => $songs
        ],200);
    }



    public function readOne($id) {
        $song = Song::with('artist')->find($id);

        if (!$song) {
            return response()->json([
                'message' => 'Song not found'
            ],404);
        }

        return response()->json([
            'message' => 'Song found',
            'song' => $song
        ],200);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required|string|max:255|unique:songs,title',
            'artist_id' => 'required|integer|exists:artists,id',
            'duration' => 'required|integer|min:1|max:999999',
        ]);

        $song = Song::create($data);
        $song->refresh()->load('artist');

        return response()->json([
            'message' => 'Song created successfully',
            'song' => $song
        ]);
    }

    public function update(Request $request, $id) {
        $song = Song::find($id);

        if (!$song) {
            return response()->json([
                'message' => 'Song not found'
            ],404);
        }

        $data = $request->validate([
            'title' => [
                'required','string','max:255',
                Rule::unique('songs','title')->ignore($song->id),
            ],
            'artist_id' => 'required|integer|exists:artists,id',
            'duration' => 'required|integer|min:1|max:999999',

        ]);

        $song->update($data);
        $song->load('artist');

        return response()->json([
            'message' => 'Song updated successfully',
            'song'=> $song
        ],200);
    }

    public function toggleActive($id) {
        $song = Song::find($id);

        if (!$song) {
            return response()->json([
                'message' => 'Song not found'
            ],404);
        }

        $song->update([
            'is_active' => !$song->is_active
        ]);
        $song->load('artist');

        return response()->json([
            'message' => $song->is_active
                ? 'Song activated successfully'
                : 'Song deactivated successfully',
            'song' => $song
        ],200);
    }

    public function delete($id) {
        $song = Song::find($id);

        if(!$song) {
            return response()->json([
                'message' => 'Song not found'
            ],404);
        }

        if ($song->photo) {
            Storage::disk('public')->delete($song->photo);
        }

        if ($song->audio) {
            Storage::disk('public')->delete($song->audio);
        }

        $song->delete();

        return response()->json([
            'message' => 'Song deleted successfully'
        ]);

    }

}
