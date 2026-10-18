<x-layout>
    <form method="POST" enctype="multipart/form-data" action="/songs/{{ $song->id }}" class="space-y-4">
        @csrf
        @method('PATCH')

        <div class="col-span-full">
            <label for="title" class="block text-sm/6 font-medium">Edit Your Song</label>
            <div class="mt-2">
                <input type="text" id="title" name="title" class="input w-full @error('title') file-input-error @enderror" placeholder="Title" value="{{ $song->title }}" />
                <x-forms.error name="title"/>
            </div>
        </div>
        <label for="icon" class="block text-xs font-medium mb-0 ml-12">
            Change Icon
        </label>
        <img src="/songs/{{ $song->id }}/icon" alt="{{ $song->title }}" class="h-10 w-10 rounded-md object-cover inline">
        <input type="file" name="icon" id="icon" accept="image/webp" class="file-input mt-1 @error('icon') file-input-error @enderror">
        <x-forms.error name="icon"/>
        <div class="mt-6 flex items-center gap-x-2">
            <button type="submit" class="btn btn-soft btn-primary">Update</button>
            <button type="submit" form="delete-idea-form" class="btn btn-soft btn-secondary">Delete</button>
        </div>
    </form>
    <form id="delete-idea-form" method="POST" action="/songs/{{ $song->id }}">
        @csrf
        @method('DELETE')
    </form>
</x-layout>
