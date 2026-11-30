<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Laravel\Scout\Attributes\SearchUsingFullText;
use Laravel\Scout\Attributes\SearchUsingPrefix;
use Laravel\Scout\Searchable;

class Song extends Model
{
    use HasUuids;
    use Searchable;

    #[SearchUsingPrefix(['title'])]
    #[SearchUsingFullText(['title'])]
    public function toSearchableArray(): array
    {
        return [
            'title' => $this->title,
        ];
    }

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

    public static function statusCounts(User $user): Collection
    {
        $counts = $user->songs()
            ->selectRaw('is_active, count(*) as count')->groupBy('is_active')->pluck('count', 'is_active');

        return collect([true, false])
            ->mapWithKeys(fn ($is_active) => [
                $is_active => $counts->get($is_active, 0),
            ])
            ->put('all', $user->songs()->count());
    }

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
