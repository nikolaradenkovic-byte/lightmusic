<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Songs</h1>
            <p class="text-muted-foreground text-sm mt-2">Publish your songs. Make tunes.</p>
        </header>

        <div class="mt-10 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse ($songs as $song)
                    <x-card href="{{ route('song.show', $song) }}">
                        <h3 class="text-foreground text-lg">{{ $song->title }}</h3>
                        <div class="mt-1">
                            <x-song.status-label active="{{ $song->is_active }}">
                                {{ $song->is_active ? 'Active' : 'Inactive' }}
                            </x-song.status-label>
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
    </div>
</x-layout>
