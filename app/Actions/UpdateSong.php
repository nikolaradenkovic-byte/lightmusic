<?php

namespace App\Actions;

use App\Models\Song;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class UpdateSong
{
    public function handle(array $attributes, Song $song): void
    {
        $data = collect($attributes)->only([
            'title', 'is_active', 'lyrics',
        ])->toArray();

        $icon = $attributes['icon'] ?? null;
        if($icon instanceof UploadedFile) {
            $data['icon'] = DB::raw('0x'.bin2hex(file_get_contents($icon->getRealPath())));
            $data['icon_mime_type'] = $icon->getMimeType();
        }

        $genres = collect($attributes['genres'] ?? [])->toArray();

        DB::transaction(function () use ($song, $data, $icon, $genres) {
            $song->update($data);

            if (!empty($genres)) {
                $song->genres()->sync($genres);
            }
        });

    }
}
