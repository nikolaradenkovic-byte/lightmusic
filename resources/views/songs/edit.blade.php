<x-layout>
    <form method="POST" enctype="multipart/form-data" action="/songs/{{ $song->id }}">
        @csrf
        @method('PATCH')
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto">
            <legend class="fieldset-legend">Edit Song</legend>

            <label class="label" for="title">Title</label>
            <input class="input" name="title" placeholder="Title" id="title" @error('title') file-input-error @enderror value="{{ $song->title }}" required />
            <x-forms.error name="title" />

            <label for="icon" class="label">Upload Icon</label>
            <div class="flex items-center space-x-3">
                <img src="/songs/{{ $song->id }}/icon" alt="{{ $song->title }}" class="rounded-box h-8 w-8">
                <input type="file" name="icon" id="icon" accept="image/webp" class="file-input @error('icon') file-input-error @enderror">
                <x-forms.error name="icon" />
            </div>

            <button class="btn btn-neutral mt-4">Edit</button>
            <button type="submit" form="delete-idea-form" class="btn btn-secondary mt-4">Delete</button>
        </fieldset>
    </form>
    <form id="delete-idea-form" method="POST" action="/songs/{{ $song->id }}">
        @csrf
        @method('DELETE')
    </form>
</x-layout>
