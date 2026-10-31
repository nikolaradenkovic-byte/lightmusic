<x-layout.layout title="Home">
    @if($songs->count())
        <div class="mt-6 text-base-content">
            <h2 class="text-lg font-bold">Your Songs</h2>
            <ul class="mt-6 space-y-3 grid grid-cols-2 gap-x-6 gap-y-4">
                @foreach($songs as $song)
                    <x-restore-card :id="$song->id" :title="$song->title" :duration="$song->duration" :audio_mime_type="$song->audio_mime_type" />
                @endforeach
            </ul>
        </div>
    @else
        <p>No Inactive Songs Yet.</p>
    @endif
</x-layout.layout>
