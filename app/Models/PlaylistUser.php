<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Table(name: 'playlist_user')]
class PlaylistUser extends Pivot
{
    use HasUuids;
}
