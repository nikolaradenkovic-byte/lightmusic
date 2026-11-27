<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Genre extends Model
{
    use HasUuids;

    public $timestamps = false;

    public function songs(): BelongsToMany
    {
        return $this->belongsToMany(Song::class)
            ->using(GenreSong::class)
            ->withTimestamps();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->using(GenreUser::class)->withTimestamps();
    }

}
