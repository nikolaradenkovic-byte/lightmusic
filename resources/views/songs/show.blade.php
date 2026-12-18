<x-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <div class="flex justify-between items-center">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('song.recommend') }}" wire:navigate class="flex items-center gap-x-2 text-sm font-medium">
                <x-icons.arrow-back />
                Back to Songs</a>
            <div class="gap-x-3 flex items-center text-sm font-medium">
                <a href="{{ route('song.stream', $song) }}" class="btn btn-outlined" download>Download</a>
                <button class="btn btn-outlined" @click="$dispatch('add-to-queue', { src: @js(route('song.stream', $song)), title: @js($song->title), id: @js($song->id)});">Queue Song</button>
                <button class="btn" @click="$dispatch('play-song', { src: @js(route('song.stream', $song)), title: @js($song->title), id: @js($song->id)});">Play</button>
                @can('update', $song)
                    <button
                        x-data
                        class="btn btn-outlined flex items-center gap-x-2"
                        data-test="edit-song-button"
                        @click="$dispatch('open-modal', 'edit-song')">
                        <x-icons.external />

                        Edit Song
                    </button>
                    <form method="POST" action="{{ route('song.destroy', $song) }}">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-outlined text-red-500">Delete</button>
                    </form>
                @endcan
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
                        <a href="{{ route('genre.songs', $genre) }}" wire:navigate>
                            <x-song.status-label genre="1">{{ $genre->name }}</x-song.status-label>
                        </a>
                    @endforeach
                @endif
                <div class="text-muted-foreground text-sm">{{ $song->created_at->diffForHumans() }}</div>
                <div class="flex items-center justify-start">
                    <form method="POST" action="{{ route('song.like', $song) }}" id="likeSong">
                        @csrf
                        <button type="submit" role="checkbox" class="size-5 flex items-center justify-center rounded-lg text-primary-foreground {{ $song->favorites->contains(Auth::user()) ? 'bg-primary' : 'border border-primary' }}">&check;</button>
                    </form>
                </div>
                <div class="text-muted-foreground text-sm">{{ $song->like_count }} Likes</div>
                @foreach ($song->users as $user)
                    <a href="{{ route('artist.show', $user) }}" wire:navigate>
                        <div class="text-muted-foreground text-sm">{{ $user->username }}</div>
                    </a>
                @endforeach
                <div class="text-muted-foreground text-sm">{{ floor($song->duration / 60) }}:{{ sprintf('%02d', $song->duration % 60) }}</div>
                <form method="POST" action="" x-data>
                    @csrf
                    <input type="hidden" name="song_id" value="{{ $song->id }}">

                    <select
                        id="playlists"
                        @change="
                            if ($event.target.value) {
                                const form = $el.closest('form');
                                form.action = `/playlists/${$event.target.value}/songs`;
                                form.submit();
                            }
                        "
                        class="input inline-block"
                    >
                        <option value="" selected disabled>Add to playlist</option>
                        @foreach ($playlists as $playlist)
                            <option value="{{ $playlist->id }}">{{ $playlist->name }}</option>
                        @endforeach
                    </select>
                </form>
                @can('update', $song)
                    <form method="POST" action="" x-data>
                        @csrf
                        <input type="hidden" name="song_id" value="{{ $song->id }}">

                        <select
                            id="albums"
                            @change="
                                if ($event.target.value) {
                                    const form = $el.closest('form');
                                    form.action = `/albums/${$event.target.value}/songs`;
                                    form.submit();
                                }
                            "
                            class="input inline-block"
                        >
                            <option value="" selected disabled>Add to album</option>
                            @foreach ($albums as $album)
                                <option value="{{ $album->id }}">{{ $album->name }}</option>
                            @endforeach
                        </select>
                    </form>
                @endcan
            </div>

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
        <div class="mt-10 text-muted-foreground">
            <h1>Add a comment</h1>
                <form action="{{ route('comment.store', $song) }}" method="POST" class="mt-10 space-y-4 mb-10" enctype="multipart/form-data">
                    @csrf

                    <x-form.field type="textarea" name="comment" label="Comment" />

                    <div class="space-y-2">
                        <label for="attachment" class="label">Featured Icon</label>
                        <input type="file" name="attachment" accept=".webp">
                        <x-form.error name="attachment" />
                    </div>

                    <button type="submit" class="btn mt-2 h-10 w-full" data-test="comment-button">Post Comment</button>
                </form>
            <div class="grid md:grid-cols-1 gap-6">
                @forelse ($song->comments->sortByDesc('created_at') as $comment)
                    <x-card is="div" class="space-y-2">
                        <div class="flex items-center justify-start">
                            <x-song.status-label>{{ $comment->user->username }}</x-song.status-label>
                            <x-song.status-label>{{ $comment->created_at->diffForHumans() }}</x-song.status-label>
                        </div>
                        <div class="text-foreground max-w-none cursor-pointer">{{ $comment->comment }}</div>
                        @if($comment->attachment_mime_type)
                            <div class="space-y-2">
                                <img src="{{ route('comment.attachment', $comment) }}" alt="{{ $comment->user->username }}"
                                    class="w-half object-cover rounded-lg">
                            </div>
                        @endif
                        @can('delete', $comment)
                        <div class="flex items-center justify-end">
                            <form action="{{ route('comment.destroy', $comment) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outlined text-red-500">Delete Comment</button>
                            </form>
                        </div>
                        @endcan
                    </x-card>
                @empty
                    <x-card>
                        <p>No comments at this time.</p>
                    </x-card>
                @endforelse
            </div>
        </div>

        <x-song.modal :song="$song" :genres="$genres"/>

    </div>
</x-layout>
