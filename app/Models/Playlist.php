<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Playlist extends Model
{
    use HasUuids;

    protected $guarded = [];

    protected function casts(): array {
        return [
            'is_public' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function users() {
        return $this->belongsToMany(User::class)
            ->withTimestamps();
    }

    public function songs() {
        return $this->belongsToMany(Song::class)
            ->withPivot('position')
            ->orderByPivot('position', 'asc')
            ->withTimestamps();
    }
}
