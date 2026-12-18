<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">{{ $genre->name }}</h1>
            <p class="text-muted-foreground text-sm mt-2">Songs in this genre.</p>
        </header>
        <div class="mt-10 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6" x-data="{}">
                @forelse ($genre->songs as $song)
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
                            @foreach ($song->users as $user)
                                <a href="{{ route('artist.show', $user) }}" wire:navigate>
                                    <x-song.status-label>{{ $user->username }}</x-song.status-label>
                                </a>
                            @endforeach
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
    </div>
</x-layout>
