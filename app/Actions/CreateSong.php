<?php

namespace App\Actions;

use App\Models\User;
use App\Notifications\SongPublished;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Support\Facades\DB;

class CreateSong
{
    public function __construct(#[CurrentUser] protected User $user)
    {
        //
    }

    public function handle(array $attributes): void
    {
        $data = collect($attributes)->only([
            'title', 'is_active', 'duration', 'lyrics',
        ])->toArray();

        $icon = $attributes['icon'];
        $audio = $attributes['audio'];

        $genres = collect($attributes['genres'] ?? [])->toArray();

        $song = DB::transaction(function () use ($data, $audio, $icon, $genres) {
            $song = $this->user->songs()->create(
                array_merge(
                    $data,
                    [
                        'audio' => DB::raw('0x'.bin2hex(file_get_contents($audio->getRealPath()))),
                        'audio_mime_type' => $audio->getMimeType(),
                        'icon' => DB::raw('0x'.bin2hex(file_get_contents($icon->getRealPath()))),
                        'icon_mime_type' => $icon->getMimeType(),
                    ]
                )
            );

            if (! empty($genres)) {
                $song->genres()->sync($genres);
            }

            return $song;
        });

        $this->user->notify(new SongPublished($song));
    }
}
