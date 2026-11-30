<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Genres</h1>
            <p class="text-muted-foreground text-sm mt-2">Select your favorite genres.</p>
        </header>
        <div class="text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse ($genres as $genre)
                    <x-card is="div">
                        <h3 class="text-foreground text-lg">{{ $genre->name }}</h3>
                        @if ($genre->description)
                            <div class="text-foreground max-w-none cursor-pointer">{{ $genre->description }}</div>
                        @endif
                        <div class="flex items-center justify-end">
                            <form method="POST" action="{{ route('genres.favorite.update', $genre) }}">
                                @csrf
                                <button type="submit" role="checkbox" class="size-5 flex items-center justify-center rounded-lg text-primary-foreground {{ Auth::user()->favoriteGenres->contains($genre) ? 'bg-primary' : 'border border-primary' }}">&check;</button>
                            </form>
                        </div>
                    </x-card>
                @empty
                    <x-card>
                        <p>No genres at this time.</p>
                    </x-card>
                @endforelse
            </div>

            <div class="mt-5 flex items-center justify-end">
                <a href="{{ route('song.recommend') }}" class="btn" wire:navigate>Continue</a>
            </div>
        </div>

        <x-genre.modal/>

    </div>
</x-layout>
