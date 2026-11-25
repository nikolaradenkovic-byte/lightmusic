@props(['album' => new App\Models\Album()])

    <x-modal name="{{ $album->exists ? 'edit-album' : 'create-album' }}" title="{{ $album->exists ? 'Update Album' : 'New Album' }}">
            <form method="POST" action="{{ $album->exists ? route('album.update', $album) : route('album.store') }}"
                enctype="multipart/form-data">
                @csrf
                @if($album->exists)
                    @method('PATCH')
                @endif
                <div class="space-y-6">
                    <x-form.field
                    label="Name"
                    name="name"
                    placeholder="Enter a name for your album"
                    autofocus
                    required
                    :value="$album->name ?? ''"
                    />

                    <div class="space-y-2">
                        @if ($album->icon_mime_type)
                            <label for="icon" class="label">Featured Image</label>
                            <div class="space-y-2">
                            <div>
                                <img src="/albums/{{ $album->id }}/icon" alt=""
                                    class="w-full aspect-video object-cover rounded-lg">
                            </div>
                            <button type="submit" class="btn-outlined w-full" form="deleteImage">Delete Image</button>
                            </div>
                        @endif
                        <input type="file" name="icon" accept=".webp">
                        <x-form.error name="icon" />
                    </div>
                    <div class="flex justify-end gap-x-5">
                        <button type="button" @click="$dispatch('close-modal')">Cancel</button>
                        <button type="submit" class="btn">{{ $album->exists ? 'Update' : 'Create' }}</button>
                    </div>
                </div>
            </form>

            @if($album->exists)
                <form action="{{ route('album.removeIcon', $album) }}" method="POST" id="deleteImage" type="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            @endif
</x-modal>
