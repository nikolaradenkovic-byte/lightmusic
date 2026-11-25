<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Support\Facades\DB;

class CreatePlaylist
{
    public function __construct(#[CurrentUser] protected User $user)
    {
    }

    public function handle(array $attributes): void
    {
        $data = collect($attributes)->only([
            'name',
        ])->toArray();

        $icon = $attributes['icon'] ?? null;

        if ($icon instanceof UploadedFile) {
            $data['icon'] = DB::raw('0x'.bin2hex(file_get_contents($icon->getRealPath())));
            $data['icon_mime_type'] = $icon->getMimeType();
        }

        DB::transaction(function () use ($data) {
            $this->user->playlists()->create($data);
        });
    }
}
