<x-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <div class="flex justify-between items-center">
            <a href="{{ route('song.index') }}" class="flex items-center gap-x-2 text-sm font-medium">
                <x-icons.arrow-back />
                Back to Songs</a>
            <div class="gap-x-3 flex items-center text-sm font-medium">
                <button
                    x-data
                    class="btn btn-outlined flex items-center gap-x-2"
                    data-test="edit-song-button"
                    @click="$dispatch('open-modal', 'edit-song')">
                    <x-icons.external />

                    Edit Idea
                </button>
                <form method="POST" action="{{ route('song.destroy', $song) }}">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-outlined text-red-500">Delete</button>
                </form>

            </div>
        </div>

        <div class="mt-8 space-y-6">
            @if($song->id)
                <div class="rounded-lg overflow-hidden">
                    <img src="/songs/{{ $song->id }}/icon" alt="" class="w-full aspect-video object-cover">
                </div>
            @endif
            <h1 class="font-bold text-4xl">{{ $song->title }}</h1>

            <div class="mt-2 flex gap-x-3 items-center">
                <x-song.status-label :active="$song->is_active">{{ $song->is_active ? 'Public' : 'Private' }}</x-song.status-label>
                @if($song->genres->count())
                    @foreach ($song->genres as $genre)
                        <x-song.status-label genre="1" >{{ $genre->name }}</x-song.status-label>
                    @endforeach
                @endif
                <div class="text-muted-foreground text-sm">{{ $song->created_at->diffForHumans() }}</div>
            </div>

            <x-card class="mt-6">
                @foreach ($song->users as $user)
                    <div class="text-foreground max-w-none cursor-pointer">{{ $user->username }}</div>
                @endforeach
                <div class="text-foreground max-w-none cursor-pointer">{{ floor($song->duration / 60) }}:{{ sprintf('%02d', $song->duration % 60) }}</div>
            </x-card>

            @if($song->lyrics->count())
            <div>
                <h3 class="font-bold text-xl mt-6">Lyrics</h3>
                <div class="mt-3 space-y-2">
                    @foreach ($song->lyrics as $lyric)
                        <x-card class="text-primary font-medium flex gap-x-3 items-center">
                            {{ $lyric['time'] }}
                            {{ $lyric['text'] }}</x-card>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <x-song.modal :song="$song" :genres="$genres"/>

    </div>
</x-layout>
