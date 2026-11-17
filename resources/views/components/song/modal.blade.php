@props(['song' => new App\Models\Song(), 'genres'])

    <x-modal name="{{ $song->exists ? 'edit-song' : 'create-song' }}" title="{{ $song->exists ? 'Update Song' : 'New Song' }}">
            <form x-data="{
                is_active: @js((int)old('is_active', $song->exists ? $song->is_active : false)),
                newLyric: '',
                newTime: 0,
                lyrics: @js(old('lyrics', $song->lyrics ?? [])),
            }" method="POST" action="{{ $song->exists ? route('song.update', $song) : route('song.store') }}"
                enctype="multipart/form-data">
                @csrf
                @if($song->exists)
                    @method('PATCH')
                @endif
                <div class="space-y-6">
                    <x-form.field
                    label="Title"
                    name="title"
                    placeholder="Enter a title for your song"
                    autofocus
                    required
                    :value="$song->title ?? ''"
                    />

                    <div class="space-y-2">
                        <label for="is_active" class="label">Status</label>

                        <div class="flex gap-x-3">
                            <button type="button" @click="is_active = 0" data-test="button-private"
                                class="btn flex-1 h-10" :class="{ 'btn-outlined': is_active !== 0 }">
                                Private
                            </button>
                            <button type="button" @click="is_active = 1" data-test="button-public"
                                class="btn flex-1 h-10" :class="{ 'btn-outlined': is_active !== 1 }">
                                Public

                            </button>

                            <input type="hidden" name="is_active" x-model="is_active" class="input">
                        </div>

                        <x-form.error name="is_active" />
                    </div>

                    <div class="space-y-2">
                        <label for="icon" class="label">Featured Image</label>
                        @if ($song->id)
                            <div>
                                <img src="/songs/{{ $song->id }}/icon" alt=""
                                    class="w-full aspect-video object-cover rounded-lg">
                            </div>
                        @endif
                        <input type="file" name="icon" accept=".webp">
                        <x-form.error name="icon" />
                    </div>

                    @unless ($song->exists)
                        <div class="space-y-2"
                        x-data="{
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
                    @endunless

                    <div>
                        <label for="genres" class="label">Genres</label>
                        <select name="genres[]" id="genres" class="input h-auto" multiple>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre->id }}"
                                    {{ in_array($genre->id, old('genres', $song->genres->pluck('id')->toArray())) ? 'selected' : '' }}>
                                    {{ $genre->name }}</option>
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
                                    <button type="button" aria-label="Remove lyric" @click="lyrics.splice(index, 1)"
                                        class="form-muted-icon">
                                        <x-icons.close />
                                    </button>
                                </div>
                            </template>

                            <div class="flex gap-x-2 items-center">
                                <input x-model="newTime" type="number" id="new-timestamp" data-text="new-timestamp"
                                    placeholder="0" class="input w-30">
                                <input x-model="newLyric" type="text" id="new-lyric" data-test="new-lyric"
                                    placeholder="Enter song lyrics" class="input flex-1">
                                <button type="button"
                                    @click="lyrics.push({ text: newLyric, time: parseInt(newTime) }); newLyric = ''; newTime = 0"
                                    :disabled="newLyric.trim().length === 0" data-test="submit-new-lyric-button"
                                    aria-label="Add a new lyric" class="form-muted-icon">
                                    <x-icons.close class="rotate-45" />
                                </button>
                            </div>
                        </fieldset>
                    </div>

                    <div class="flex justify-end gap-x-5">
                        <button type="button" @click="$dispatch('close-modal')">Cancel</button>
                        <button type="submit" class="btn">{{ $song->exists ? 'Update' : 'Create' }}</button>
                    </div>
                </div>
            </form>
        </x-modal>
