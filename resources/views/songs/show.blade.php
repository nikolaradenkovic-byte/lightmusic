<x-layout>
    <div class="mt-8 text-white">
        <h2 class="text-lg font-bold">Your Song</h2>
        <ul class="mt-4 space-y-3">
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
            <div class="mt-6">
                <a href="/songs/{{ $song->id }}/edit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Edit</a>
            </div>
        </ul>
    </div>
</x-layout>
