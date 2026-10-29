<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Unguarded]
class Genre extends Model
{
    use HasUuids;

    public function songs(): BelongsToMany
    {
        return $this->belongsToMany(Song::class)
            ->using(GenreSong::class)
            ->withTimestamps();
    }
}
