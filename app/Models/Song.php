<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $fillable = [
        'title',
        'artist_id',
        'duration',
        'is_active',
    ];

    protected $appends = ['photo_url', 'audio_url'];

    protected function casts(): array {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function artist() {
        return $this->belongsTo(Artist::class);
    }

    public function getPhotoUrlAttribute() {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    public function getAudioUrlAttribute() {
        return $this->audio ? asset('storage/' . $this->audio) : null;
    }
}
