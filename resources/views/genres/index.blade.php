<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Genres</h1>
            <p class="text-muted-foreground text-sm mt-2">Create genres.</p>
            <x-card x-data @click="$dispatch('open-modal', 'create-genre')" is="button" type="button"
                data-test="create-genre-button" class="mt-10 cursor-pointer h-32 w-full text-left">
                <p>Add a new genre.</p>
            </x-card>
        </header>
        <div class="mt-10 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse ($genres as $genre)
                    <x-card is="div">
                        <h3 class="text-foreground text-lg">{{ $genre->name }}</h3>
                        @if ($genre->description)
                            <div class="text-foreground max-w-none cursor-pointer">{{ $genre->description }}</div>
                        @endif
                        <form action="{{ route('genre.destroy', $genre) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="flex items-center justify-end">
                                <button
                                    type="submit"
                                    class="btn btn-outlined flex items-center gap-x-2"
                                    >
                                    <x-icons.close />
                                    Delete Genre
                                </button>
                            </div>
                        </form>
                    </x-card>
                @empty
                    <x-card>
                        <p>No genres at this time.</p>
                    </x-card>
                @endforelse
            </div>
        </div>

        <x-genre.modal/>

    </div>
</x-layout>
