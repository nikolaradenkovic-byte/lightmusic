<x-layout.layout>
    <div class="card bg-base-300 p-6">
        <figure class="px-10 pt-10">
            <img
                src="/songs/{{ $song->id }}/icon"
                alt="{{ $song->title }}"
                class="rounded-xl w-60" />
        </figure>
        <div class="card-body">
            <p class="card-title">{{ $song->title }}</p>
            <p>{{ floor($song->duration / 60) }}:{{ sprintf('%02d', $song->duration % 60) }}</p>
            <div class="card-actions">
                <audio controls class="h-8 max-w-xs rounded-md">
                    <source src="/songs/{{ $song->id }}/stream" type="{{ $song->audio_mime_type }}">
                        Your browser does not support the audio element.
                </audio>
            </div>
        </div>
            <div class="mt-6">
                @can('update', $song)
                    <a href="/songs/{{ $song->id }}/edit" class="btn btn-soft btn-accent">Edit</a>
                @endcan
                <button class="btn btn-soft btn-primary">Play</button>
            </div>
    </div>
</x-layout.layout>
