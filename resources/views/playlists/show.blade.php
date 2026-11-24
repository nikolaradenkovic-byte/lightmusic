<x-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <div class="flex justify-between items-center">
            <a href="{{ route('playlist.index') }}" class="flex items-center gap-x-2 text-sm font-medium">
                <x-icons.arrow-back />
                Back to Playlists</a>
            <div class="gap-x-3 flex items-center text-sm font-medium">
                <button
                    x-data
                    class="btn btn-outlined flex items-center gap-x-2"
                    data-test="edit-playlist-button"
                    @click="$dispatch('open-modal', 'edit-playlist')">
                    <x-icons.external />

                    Edit Playlist
                </button>
                <form method="POST" action="{{ route('playlist.destroy', $playlist) }}">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-outlined text-red-500">Delete</button>
                </form>

            </div>
        </div>

        <div class="mt-8 space-y-6">
            @if($playlist->icon_mime_type)
                <div class="rounded-lg overflow-hidden">
                    <img src="/playlists/{{ $playlist->id }}/icon" alt="" class="w-full aspect-video object-cover">
                </div>
            @endif
            <h1 class="font-bold text-4xl">{{ $playlist->name }}</h1>

            <div class="grid md:grid-cols-2 gap-6">
                @forelse ($playlist->songs as $song)
                    <x-card href="{{ route('song.show', $song) }}">
                        @if ($song->id)
                            <div class="mb-4 -mx-4 -mt-4 rounded-t-lg overflow-hidden">
                                <img src="/songs/{{ $song->id }}/icon" alt=""
                                    class="w-full aspect-video object-cover">
                            </div>
                        @endif
                        <h3 class="text-foreground text-lg">{{ $song->title }}</h3>
                        <div class="mt-1">
                            <x-song.status-label active="{{ $song->is_active }}">
                                {{ $song->is_active ? 'Public' : 'Private' }}
                            </x-song.status-label>
                            @if ($song->genres->count())
                                @foreach ($song->genres as $genre)
                                    <x-song.status-label genre="1">{{ $genre->name }}</x-song.status-label>
                                @endforeach
                            @endif
                        </div>
                        <div class="mt-4 flex items-center justify-between line-clamp-3">
                            <div>{{ floor($song->duration / 60) }}:{{ sprintf('%02d', $song->duration % 60) }}</div>
                            <div>{{ $song->created_at->diffForHumans() }}</div>
                        </div>
                    </x-card>
                @empty
                    <x-card>
                        <p>No songs at this time.</p>
                    </x-card>
                @endforelse
            </div>
        </div>
        <x-playlist.modal :playlist="$playlist" />

    </div>
</x-layout>
