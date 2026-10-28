<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\Pivot;

class GenreSong extends Pivot
{
    use HasUuids;

    protected $table = 'genre_song';
}
