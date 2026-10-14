<x-layout title="Home">
    <form method="POST" enctype="multipart/form-data" action="/songs" class="space-y-4">
        @csrf

        <div class="col-span-full">
            <label for="title" class="block text-sm/6 font-medium text-white">New Song</label>
            <div class="mt-2">
                <input type="text" name="title" id="title" placeholder="Title" required
                    class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6">
            </div>

            <div class="mt-4 flex flex-col gap-y-3 sm:flex-row sm:items-center sm:gap-x-6">
                <div>
                    <label for="file" class="block text-xs font-medium text-gray-300">Upload Song</label>
                    <input type="file" name="audio" id="audio" accept="audio/*" required
                        class="mt-1 block text-sm text-gray-400 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-500 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-indigo-400">
                </div>

                <div>
                    <label for="icon" class="block text-xs font-medium text-gray-300">Song Icon</label>
                    <input type="file" name="icon" id="icon" accept="image/*"
                        class="mt-1 block text-sm text-gray-400 file:mr-4 file:rounded-md file:border-0 file:bg-white/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-white/20">
                </div>
            </div>

            <input type="hidden" name="duration" id="duration">
        </div>

        <div class="mt-6 flex items-center gap-x-6">
            <button type="submit"
                class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
        </div>
    </form>

    <script>
        document.getElementById('audio').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (!file) return;

            const audio = new Audio(URL.createObjectURL(file));

            audio.onloadedmetadata = () => {
                document.getElementById('duration').value = Math.round(audio.duration);
                URL.revokeObjectURL(audio.src);
            };
        });
    </script>

    @if($songs->count())
        <div class="mt-8 text-white">
            <h2 class="text-lg font-bold">Your Songs</h2>

            <ul class="mt-4 space-y-3">
                @foreach($songs as $song)
                    <li class="flex items-center justify-between gap-x-4 rounded-lg bg-white/5 p-3 outline-1 -outline-offset-1 outline-white/10">

                        <div class="flex items-center gap-x-3">
                                <img src="/songs/{{ $song->id }}/icon"
                                     alt="{{ $song->title }}"
                                     class="h-10 w-10 rounded-md object-cover">

                            <div>
                                <a href="/songs/{{ $song->id }}/"><p class="font-medium text-white">{{ $song->title }}</p></a>
                                <p class="text-xs text-gray-400">{{ floor($song->duration / 60) }}:{{ sprintf('%02d', $song->duration % 60) }}</p>
                            </div>
                        </div>

                        <div>
                            <audio controls class="h-8 max-w-xs rounded-md">
                                <source src="/songs/{{ $song->id }}/stream" type="{{ $song->audio_mime_type }}">
                                Your browser does not support the audio element.
                            </audio>
                        </div>

                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</x-layout>
