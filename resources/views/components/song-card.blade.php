@props([
    'id',
    'title',
    'duration',
    'audio_mime_type',
])
<div class="card bg-base-300 w-96 shadow-sm">
    <figure class="px-10 pt-10">
        <img
            src="/songs/{{ $id }}/icon"
            alt="{{ $title }}"
            class="rounded-xl w-60" />
    </figure>
    <div class="card-body">
        <a href="/songs/{{ $id }}" class="card-title">{{ $title }}</a>
        <p>{{ floor($duration / 60) }}:{{ sprintf('%02d', $duration % 60) }}</p>
        <div class="card-actions">
            {{-- <audio controls class="h-8 max-w-xs rounded-md">
                <source src="/songs/{{ $id }}/stream" type="{{ $audio_mime_type }}">
                    Your browser does not support the audio element.
            </audio> --}}
            <button class="btn btn-soft btn-primary">Play</button>
        </div>
    </div>
</div>
