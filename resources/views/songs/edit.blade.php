<x-layout>
    <form method="POST" enctype="multipart/form-data" action="/songs/{{ $song->id }}" class="space-y-4">
        @csrf
        @method('PATCH')

        <div class="col-span-full">
            <label for="title" class="block text-sm/6 font-medium text-white">Edit Your Song</label>
            <div class="mt-2">
                <input type="text" id="title" name="title" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" placeholder="Title" value="{{ $song->title }}" required />
                <x-forms.error name="title"/>
            </div>
        </div>
        <label for="icon" class="block text-xs font-medium text-gray-300 mb-0 ml-17">
            Change Icon
        </label>
        <img src="/songs/{{ $song->id }}/icon" alt="{{ $song->title }}" class="h-10 w-10 rounded-md object-cover inline">
        <input type="file" name="icon" id="icon" accept="image/webp" class="mt-2 ml-5 inline text-sm text-gray-400 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-950 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-indigo-900">
        <x-forms.error name="icon"/>
        <div class="mt-6 flex items-center gap-x-2">
            <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Update</button>
            <button type="submit" form="delete-idea-form" class="rounded-md bg-red-500 px-3 py-2 text-sm font-semibold text-white hover:bg-red-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500">Delete</button>
        </div>
    </form>
    <form id="delete-idea-form" method="POST" action="/songs/{{ $song->id }}">
        @csrf
        @method('DELETE')
    </form>
</x-layout>
