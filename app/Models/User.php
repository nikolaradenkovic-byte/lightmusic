<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasUuids;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_artist' => 'boolean',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    public function songs() {
        return $this->belongsToMany(Song::class)
            ->withTimestamps();
    }

    public function history() {
        return $this->belongsToMany(Song::class, 'histories')
            ->withTimestamps();
    }

    public function favorites() {
        return $this->belongsToMany(Song::class, 'favorites')
            ->withTimestamps();
    }

    public function playlists() {
        return $this->belongsToMany(Playlist::class)
            ->withTimestamps();
    }

    public function albums() {
        return $this->belongsToMany(Album::class)
            ->withTimestamps();
    }
}
