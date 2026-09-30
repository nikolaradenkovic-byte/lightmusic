<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Song extends Model
{
    use HasUuids;
    protected $guarded = [];

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    public function users() {
        return $this->belongsToMany(User::class);
    }

    public function history() {
        return $this->belongsToMany(User::class, 'histories')->withTimestamps();
    }

    public function favorites() {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function albums() {
        return $this->belongsToMany(Album::class)
            ->withPivot('position')
            ->withTimestamps();
    }

    public function playlists() {
        return $this->belongsToMany(Playlist::class);
    }

    public function genres() {
        return  $this->belongsToMany(Genre::class);
    }
}
