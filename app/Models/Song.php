<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Song extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'view_count' => 'integer',
            'like_count' => 'integer',
            'duration' => 'integer',
            'is_active' => 'boolean',
            'lyrics' => AsArrayObject::class,
        ];
    }

    protected $attributes = [
        'is_active' => true,
        'view_count' => 0,
        'like_count' => 0,
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->using(SongUser::class)
            ->withTimestamps();
    }

    public function history(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'histories')
            ->using(History::class)
            ->withTimestamps();
    }

    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->using(Favorite::class)
            ->withTimestamps();
    }

    public function albums(): BelongsToMany
    {
        return $this->belongsToMany(Album::class)
            ->using(AlbumSong::class)
            ->withPivot('position')
            ->withTimestamps();
    }

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class)
            ->using(PlaylistSong::class)
            ->withPivot('position')
            ->withTimestamps();
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class)
            ->using(GenreSong::class)
            ->withTimestamps();
    }
}
