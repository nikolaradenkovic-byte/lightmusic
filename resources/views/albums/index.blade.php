<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Albums</h1>
            <p class="text-muted-foreground text-sm mt-2">Create albums.</p>
            <x-card x-data @click="$dispatch('open-modal', 'create-album')" is="button" type="button"
                data-test="create-album-button" class="mt-10 cursor-pointer h-32 w-full text-left">
                <p>Add a new album.</p>
            </x-card>
        </header>
        <div class="mt-10 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse ($albums as $album)
                    <x-card href="{{ route('album.show', $album) }}" wire:navigate>
                        @if ($album->icon_mime_type)
                            <div class="mb-4 -mx-4 -mt-4 rounded-t-lg overflow-hidden">
                                <img src="/albums/{{ $album->id }}/icon" alt=""
                                    class="w-full aspect-video object-cover">
                            </div>
                        @endif
                        <h3 class="text-foreground text-lg">{{ $album->name }}</h3>
                    </x-card>
                @empty
                    <x-card>
                        <p>No albums at this time.</p>
                    </x-card>
                @endforelse
            </div>
        </div>
        <x-album.modal />
    </div>
</x-layout>
