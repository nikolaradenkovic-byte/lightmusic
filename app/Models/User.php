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

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    public function songs() {
        return $this->belongsToMany(Song::class);
    }

    public function history() {
        return $this->belongsToMany(Song::class, 'histories');
    }

    public function favorites() {
        return $this->belongsToMany(Song::class, 'favorites');
    }

    public function playlists() {
        return $this->belongsToMany(Playlist::class);
    }

    public function albums() {
        return $this->belongsToMany(Album::class);
    }
}
