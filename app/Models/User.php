<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUuids, Notifiable;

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

    protected $attributes = [
        'is_artist' => false,
        'is_admin' => false,
        'is_active' => true,
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function songs(): BelongsToMany
    {
        return $this->belongsToMany(Song::class)
            ->using(SongUser::class)
            ->withTimestamps();
    }

    public function history(): BelongsToMany
    {
        return $this->belongsToMany(Song::class, 'histories')
            ->using(History::class)
            ->withTimestamps();
    }

    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(Song::class, 'favorites')
            ->using(Favorite::class)
            ->withTimestamps();
    }

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class)
            ->using(PlaylistUser::class)
            ->withTimestamps();
    }

    public function albums(): BelongsToMany
    {
        return $this->belongsToMany(Album::class)
            ->using(AlbumUser::class)
            ->withTimestamps();
    }

    public function favoriteGenres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class)->using(GenreUser::class)->withTimestamps();
    }

    public function following()
    {
        return $this->belongsToMany(User::class, 'followers', 'follower_id', 'following_id')->using(Follower::class)->withTimestamps();
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'followers', 'following_id', 'follower_id')->using(Follower::class)->withTimestamps();
    }

    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    public function isArtist(): bool
    {
        return $this->is_artist === true;
    }

    public function formattedBiography(): Attribute
    {
        return Attribute::get(fn ($value, $attributes) => str($attributes['biography'])->markdown());
    }
}
