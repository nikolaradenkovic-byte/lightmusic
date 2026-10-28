<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AlbumSong extends Pivot
{
    use HasUuids;

    protected $table = 'album_song';
}
