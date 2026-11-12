<?php

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;

it('shows all songs', function () {
    $this->actingAs($user = User::factory()->create());

    $audio = UploadedFile::fake()->create('track.mp3', 100, 'audio/mpeg');
    $icon = UploadedFile::fake()->image('cover.webp', 400, 400);

    $user->songs()->create([
        'title' => 'Song Title',
        'audio' => DB::raw("X'".bin2hex(file_get_contents($audio->getRealPath()))."'"),
        'audio_mime_type' => $audio->getMimeType(),
        'icon' => DB::raw("X'".bin2hex(file_get_contents($icon->getRealPath()))."'"),
        'icon_mime_type' => $icon->getMimeType(),
        'duration' => 180,
    ]);

    visit('/songs')
        ->assertSee('Song Title');
});

it('shows a single song', function () {
    $this->actingAs($user = User::factory()->create());

    $audio = UploadedFile::fake()->create('track.mp3', 100, 'audio/mpeg');
    $icon = UploadedFile::fake()->image('cover.webp', 400, 400);

    $song = $user->songs()->create([
        'title' => 'Song Title',
        'audio' => DB::raw("X'".bin2hex(file_get_contents($audio->getRealPath()))."'"),
        'audio_mime_type' => $audio->getMimeType(),
        'icon' => DB::raw("X'".bin2hex(file_get_contents($icon->getRealPath()))."'"),
        'icon_mime_type' => $icon->getMimeType(),
        'duration' => 180,
    ]);

    visit('/songs/'.$song->id)
        ->assertSee('Back to Songs');
});

it('shows an edit form to update a song', function () {
    $this->actingAs($user = User::factory()->create());

    $audio = UploadedFile::fake()->create('track.mp3', 100, 'audio/mpeg');
    $icon = UploadedFile::fake()->image('cover.webp', 400, 400);

    $song = $user->songs()->create([
        'title' => 'Song Title',
        'audio' => DB::raw("X'".bin2hex(file_get_contents($audio->getRealPath()))."'"),
        'audio_mime_type' => $audio->getMimeType(),
        'icon' => DB::raw("X'".bin2hex(file_get_contents($icon->getRealPath()))."'"),
        'icon_mime_type' => $icon->getMimeType(),
        'duration' => 180,
    ]);

    visit('/songs/'.$song->id.'/edit')
        ->assertSee('Delete');
});

it('comments belong to user', function () {
    $user = User::factory()->create();

    expect($user->comments)->toBeInstanceOf(Collection::class);
});

it('songs belong to user', function () {
    $user = User::factory()->create();

    expect($user->songs)->toBeInstanceOf(Collection::class);
});
