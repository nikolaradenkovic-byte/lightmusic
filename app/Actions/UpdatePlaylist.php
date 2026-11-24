<?php

namespace App\Actions;

use App\Models\Playlist;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class UpdatePlaylist
{
    public function handle(array $attributes, Playlist $playlist): void
    {
        $data = collect($attributes)->only([
            'name',
        ])->toArray();

        $icon = $attributes['icon'] ?? null;

        if ($icon instanceof UploadedFile) {
            $data['icon'] = DB::raw('0x'.bin2hex(file_get_contents($icon->getRealPath())));
            $data['icon_mime_type'] = $icon->getMimeType();
        }


        DB::transaction(function () use ($playlist, $data) {
            $playlist->update($data);
        });

    }
}
