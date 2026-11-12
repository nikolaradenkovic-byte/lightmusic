<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Songs</h1>
            <p class="text-muted-foreground text-sm mt-2">Publish your songs. Make tunes.</p>
            <x-card
                x-data
                @click="$dispatch('open-modal', 'create-song')"
                is="button"
                type="button"
                data-test="create-song-button"
                class="mt-10 cursor-pointer h-32 w-full text-left"
                >
                <p>Add a new song to the library.</p>
            </x-card>
        </header>

        <div>
            <a href="/songs" class="btn {{ request()->has('is_active') ? (request('is_active') != 'false' && request('is_active') != 'true') ? '' : 'btn-outlined' : '' }}">All <span class="text-xs pl-3">{{ $statusCounts->get('all') }}</span></a>
            <a href="/songs?is_active=false" class="btn {{ request('is_active') === 'false' ? '' : 'btn-outlined' }}">Private <span class="text-xs pl-3">{{ $statusCounts->get('0') }}</span></a>
            <a href="/songs?is_active=true" class="btn {{ request('is_active') === 'true' ? '' : 'btn-outlined' }}">Public <span class="text-xs pl-3">{{ $statusCounts->get('1') }}</span></a>
        </div>

        <div class="mt-10 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse ($songs as $song)
                    <x-card href="{{ route('song.show', $song) }}">
                        @if($song->id)
                            <div class="mb-4 -mx-4 -mt-4 rounded-t-lg overflow-hidden">
                                <img src="/songs/{{ $song->id }}/icon" alt="" class="w-full h-auto object-cover">
                            </div>
                        @endif
                        <h3 class="text-foreground text-lg">{{ $song->title }}</h3>
                        <div class="mt-1">
                            <x-song.status-label active="{{ $song->is_active }}">
                                {{ $song->is_active ? 'Public' : 'Private' }}
                            </x-song.status-label>
                            @if($song->genres->count())
                                @foreach ($song->genres as $genre)
                                    <x-song.status-label genre="1" >{{ $genre->name }}</x-song.status-label>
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

        <x-modal name="create-song" title="New Song">
            <form x-data="{
                is_active: 0,
                newLyric: '',
                newTime: 0,
                lyrics: [],
            }"
            method="POST"
            action="{{ route('song.store') }}"
            enctype="multipart/form-data"
            >
                @csrf
                <div class="space-y-6">
                    <x-form.field
                    label="Title"
                    name="title"
                    placeholder="Enter a title for your song"
                    autofocus
                    required
                />

                    <div class="space-y-2">
                        <label for="is_active" class="label">Status</label>

                        <div class="flex gap-x-3">
                            <button
                                type="button"
                                @click="is_active = 0"
                                data-test="button-private"
                                class="btn flex-1 h-10"
                                :class="{'btn-outlined': is_active !== 0}"
                            >
                                Private
                            </button>
                            <button
                                type="button"
                                @click="is_active = 1"
                                data-test="button-public"
                                class="btn flex-1 h-10"
                                :class="{'btn-outlined': is_active !== 1}"
                            >
                                Public

                            </button>

                            <input type="hidden" name="is_active" :value="is_active" class="input">
                        </div>

                        <x-form.error name="is_active" />
                    </div>

                    <div>
                        <label for="icon" class="label">Featured Image</label>
                        <input type="file" name="icon" accept=".webp">
                        <x-form.error name="icon" />
                    </div>

                    <div x-data="{
                    duration: '',
                    extractDuration(event) {
                        const file = event.target.files[0];
                        if (!file) return;

                        const reader = new FileReader();
                        reader.onload = (e) => {
                            const audio = new Audio();
                            audio.src = e.target.result;
                            audio.addEventListener('loadedmetadata', () => {
                                this.duration = Math.round(audio.duration);
                            });
                        };
                        reader.readAsDataURL(file);
                    }
                }">
                        <label for="audio" class="label">Song</label>
                        <input type="file" name="audio" accept=".mp3" @change="extractDuration($event)">
                        <x-form.error name="audio" />

                        <input type="hidden" name="duration" class="input" x-model="duration">
                        <p x-text="duration"></p>
                    </div>

                    <div>
                        <label for="genres" class="label">Genres</label>
                        <select name="genres[]" id="genres" class="input h-auto" multiple>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre->id }}" {{ in_array($genre->id, old('genres', [])) ? 'selected' : '' }}>{{ $genre->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <fieldset class="space-y-3">
                            <legend class="label">Lyrics</legend>

                            <template x-for="(lyric, index) in lyrics" :key="index">
                                <div class="flex gap-x-2 items-center">
                                    <input :name="`lyrics[${index}][time]`" x-model="lyric.time" class="input w-30">
                                    <input :name="`lyrics[${index}][text]`" x-model="lyric.text" class="input flex-1">
                                    <button
                                        type="button"
                                        aria-label="Remove lyric"
                                        @click="lyrics.splice(index, 1)"
                                        class="form-muted-icon"
                                    >
                                        <x-icons.close/>
                                    </button>
                                </div>
                            </template>

                            <div class="flex gap-x-2 items-center">
                                <input
                                    x-model="newTime"
                                    type="number"
                                    id="new-timestamp"
                                    data-text="new-timestamp"
                                    placeholder="0"
                                    class="input w-30"
                                >
                                <input
                                    x-model="newLyric"
                                    type="text"
                                    id="new-lyric"
                                    data-test="new-lyric"
                                    placeholder="Enter song lyrics"
                                    class="input flex-1"
                                >
                                <button
                                    type="button"
                                    @click="lyrics.push({ text: newLyric, time: parseInt(newTime) }); newLyric = ''; newTime = 0"
                                    :disabled="newLyric.trim().length === 0"
                                    data-test="submit-new-lyric-button"
                                    aria-label="Add a new lyric"
                                    class="form-muted-icon"
                                >
                                    <x-icons.close class="rotate-45"/>
                                </button>
                            </div>
                        </fieldset>
                    </div>

                    <div class="flex justify-end gap-x-5">
                        <button type="button" @click="$dispatch('close-modal')">Cancel</button>
                        <button type="submit" class="btn">Create</button>
                    </div>
                </div>
            </form>
        </x-modal>
    </div>
</x-layout>
