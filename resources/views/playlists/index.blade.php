<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Playlists</h1>
            <p class="text-muted-foreground text-sm mt-2">Create playlists.</p>
            <x-card x-data @click="$dispatch('open-modal', 'create-playlist')" is="button" type="button"
                data-test="create-playlist-button" class="mt-10 cursor-pointer h-32 w-full text-left">
                <p>Add a new playlist.</p>
            </x-card>
        </header>
        <div class="mt-10 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse ($playlists as $playlist)
                    <x-card href="{{ route('playlist.show', $playlist) }}" wire:navigate>
                        @if ($playlist->icon_mime_type)
                            <div class="mb-4 -mx-4 -mt-4 rounded-t-lg overflow-hidden">
                                <img src="/playlists/{{ $playlist->id }}/icon" alt=""
                                    class="w-full aspect-video object-cover">
                            </div>
                        @endif
                        <h3 class="text-foreground text-lg">{{ $playlist->name }}</h3>
                    </x-card>
                @empty
                    <x-card>
                        <p>No playlists at this time.</p>
                    </x-card>
                @endforelse
            </div>
        </div>
        <x-playlist.modal />
    </div>
</x-layout>
