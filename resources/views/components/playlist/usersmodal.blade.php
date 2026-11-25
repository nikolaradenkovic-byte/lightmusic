@props(['playlist' => new App\Models\Playlist()])

    <x-modal name="playlist-users" title="Playlist Users">
        <div class="mb-5 mt-5">
            <form action="{{ route('playlist.user.store', $playlist) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <div class="space-y-4">
                        <x-form.field name="username" label="Username"/>
                        <button type="submit" class="btn btn-primary">Add User</button>
                    </div>
            </form>
        </div>
        <div class="space-y-2">
            @forelse ($playlist->users as $user)
                <div class="flex items-center justify-between p-3 rounded-lg border border-base-300">
                    <span class="font-medium">{{ $user->username }}</span>
                    <form action="{{ route('playlist.user.destroy', [$playlist, $user]) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outlined text-red-500">
                            Remove
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-sm opacity-75">No shared users yet.</p>
            @endforelse
        </div>
    </x-modal>
