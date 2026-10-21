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
            <button type="submit" form="restore-idea-form" class="btn btn-soft btn-primary">Restore</button>
        </div>
    </div>
</div>

<form id="restore-idea-form" method="POST" action="/songs/{{ $id }}/restore">
    @csrf
    @method('PATCH')
</form>
