<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Song extends Model
{
    use HasUuids;
    protected $guarded = [];

    protected function casts(): array {
        return [
            'view_count' => 'integer',
            'like_count' => 'integer',
            'duration' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function comments(): HasMany {
        return $this->hasMany(Comment::class);
    }

    public function users(): BelongsToMany {
        return $this->belongsToMany(User::class)
            ->withTimestamps();
    }

    public function history(): BelongsToMany {
        return $this->belongsToMany(User::class, 'histories')
            ->withTimestamps();
    }

    public function favorites(): BelongsToMany {
        return $this->belongsToMany(User::class, 'favorites')
            ->withTimestamps();
    }

    public function albums(): BelongsToMany {
        return $this->belongsToMany(Album::class)
            ->withPivot('position')
            ->withTimestamps();
    }

    public function playlists(): BelongsToMany {
        return $this->belongsToMany(Playlist::class)
            ->withPivot('position')
            ->withTimestamps();
    }

    public function genres(): BelongsToMany {
        return  $this->belongsToMany(Genre::class)
            ->withTimestamps();
    }
}
