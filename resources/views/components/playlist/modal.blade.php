@props(['playlist' => new App\Models\Playlist()])

    <x-modal name="{{ $playlist->exists ? 'edit-playlist' : 'create-playlist' }}" title="{{ $playlist->exists ? 'Update Playlist' : 'New Playlist' }}">
            <form method="POST" action="{{ $playlist->exists ? route('playlist.update', $playlist) : route('playlist.store') }}"
                enctype="multipart/form-data">
                @csrf
                @if($playlist->exists)
                    @method('PATCH')
                @endif
                <div class="space-y-6">
                    <x-form.field
                    label="Name"
                    name="name"
                    placeholder="Enter a name for your playlist"
                    autofocus
                    required
                    :value="$playlist->name ?? ''"
                    />

                    <div class="space-y-2">
                        @if ($playlist->icon_mime_type)
                            <label for="icon" class="label">Featured Image</label>
                            <div class="space-y-2">
                            <div>
                                <img src="/playlists/{{ $playlist->id }}/icon" alt=""
                                    class="w-full aspect-video object-cover rounded-lg">
                            </div>
                            <button type="submit" class="btn btn-outlined w-full" form="deleteImage">Delete Image</button>
                            </div>
                        @endif
                        <input type="file" name="icon" accept=".webp">
                        <x-form.error name="icon" />
                    </div>
                    <div class="flex justify-end gap-x-5">
                        <button type="button" @click="$dispatch('close-modal')">Cancel</button>
                        <button type="submit" class="btn">{{ $playlist->exists ? 'Update' : 'Create' }}</button>
                    </div>
                </div>
            </form>

            @if($playlist->exists)
                <form action="{{ route('playlist.removeIcon', $playlist) }}" method="POST" id="deleteImage" type="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            @endif
</x-modal>
