<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Songs</h1>
            <p class="text-muted-foreground text-sm mt-2">Publish your songs. Make tunes.</p>
            <x-card x-data @click="$dispatch('open-modal', 'create-song')" is="button" type="button"
                data-test="create-song-button" class="mt-10 cursor-pointer h-32 w-full text-left">
                <p>Add a new song to the library.</p>
            </x-card>
        </header>

        <div>
            <a href="/songs"
                class="btn {{ request()->has('is_active') ? (request('is_active') != 'false' && request('is_active') != 'true' ? '' : 'btn-outlined') : '' }}" wire:navigate>All
                <span class="text-xs pl-3">{{ $statusCounts->get('all') }}</span></a>
            <a href="/songs?is_active=false"
                class="btn {{ request('is_active') === 'false' ? '' : 'btn-outlined' }}" wire:navigate>Private <span
                    class="text-xs pl-3">{{ $statusCounts->get('0') }}</span></a>
            <a href="/songs?is_active=true"
                class="btn {{ request('is_active') === 'true' ? '' : 'btn-outlined' }}" wire:navigate>Public <span
                    class="text-xs pl-3">{{ $statusCounts->get('1') }}</span></a>
        </div>

        <div class="mt-10 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6" x-data="{}">
                @forelse ($songs as $song)
                    <x-card is="div">
                        @if ($song->id)
                            <div class="mb-4 -mx-4 -mt-4 rounded-t-lg overflow-hidden">
                                <img src="/songs/{{ $song->id }}/icon" alt=""
                                    class="w-full aspect-video object-cover">
                            </div>
                        @endif
                        <a href="{{ route('song.show', $song) }}" wire:navigate>
                            <h3 class="text-foreground text-lg">{{ $song->title }}</h3>
                        </a>
                        <div class="mt-1">
                            <x-song.status-label active="{{ $song->is_active }}">
                                {{ $song->is_active ? 'Public' : 'Private' }}
                            </x-song.status-label>
                            @if ($song->genres->count())
                                @foreach ($song->genres as $genre)
                                    <a href="{{ route('genre.songs', $genre) }}" wire:navigate>
                                        <x-song.status-label genre="1">{{ $genre->name }}</x-song.status-label>
                                    </a>
                                @endforeach
                            @endif
                        </div>
                        <div class="mt-4 flex items-center justify-between line-clamp-3">
                            <div>{{ floor($song->duration / 60) }}:{{ sprintf('%02d', $song->duration % 60) }}</div>
                            <div>
                                {{ $song->created_at->diffForHumans() }}
                                <button class="btn btn-outlined ml-5" @click="$dispatch('add-to-queue', { src: @js(route('song.stream', $song)), title: @js($song->title), id: @js($song->id)});">Queue Song</button>
                                <button class="btn ml-5" @click="$dispatch('play-song', { src: @js(route('song.stream', $song)), title: @js($song->title), id: @js($song->id)});">Play</button>
                                </div>
                        </div>
                    </x-card>
                @empty
                    <x-card>
                        <p>No songs at this time.</p>
                    </x-card>
                @endforelse
            </div>
        </div>

        <x-song.modal :genres="$genres"/>

    </div>
</x-layout>
