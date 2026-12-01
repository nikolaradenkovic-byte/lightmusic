<x-layout.layout>
    <x-form.form title="Edit your account" description="Need to make a tweak?">
        <form action="/profile/edit" method="POST" class="mt-10 space-y-4 mb-10" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <x-form.field name="username" label="Username" :value="$user->username" />
            <x-form.field name="email" label="Email" type="email" :value="$user->email" />
            <x-form.field name="password" label="New Password" type="password" />
            <div class="space-y-2">
                <label for="icon" class="label">Featured Icon</label>
                @if ($user->icon_mime_type)
                    <div class="space-y-2">
                        <img src="{{ route('profile.icon', $user) }}" alt="{{ $user->username }}"
                            class="w-full aspect-square object-cover rounded-lg">
                        <button class="btn btn-outlined h-10 w-full" form="deleteIcon">Remove Icon</button>
                    </div>
                @endif
                <input type="file" name="icon" accept=".webp">
                <x-form.error name="icon" />
            </div>
            <label class="label">Artist</label>
            <x-card>
                <div class="flex items-center gap-x-3">
                    <button type="submit" role="checkbox" form="artistStatus" class="size-5 flex items-center justify-center rounded-lg text-primary-foreground {{ $user->is_artist ? 'bg-primary' : 'border border-primary' }}">&check;</button>
                    <span class="{{ $user->is_artist ? 'line-through text-muted-foreground' : '' }}">Become an artist!</span>
                </div>
            </x-card>

            <x-form.field type="textarea" name="biography" label="Biography" :value="$user->biography" />
            <a href="{{ route('artist.show', $user) }}" class="btn btn-outlined h-10 w-full text-center items-center" wire:navigate>Profile Page</a>
            <a href="{{ route('genres.favorite') }}" class="btn btn-outlined h-10 w-full text-center items-center" wire:navigate>Favorite Genres</a>
            <a href="{{ route('song.mylikes') }}" class="btn btn-outlined h-10 w-full text-center items-center" wire:navigate>Favorite Songs</a>
            <a href="{{ route('song.myhistory') }}" class="btn btn-outlined h-10 w-full text-center items-center" wire:navigate>Listening History</a>
            <button data-test="logout-button" class="btn btn-outlined h-10 w-full" type="submit" form="logout">Log Out</button>
            <button type="submit" class="btn mt-2 h-10 w-full" data-test="register-button">Update Account</button>
        </form>
    </x-form.form>
    <form method="POST" action="{{ route('profile.artist', $user) }}" id="artistStatus">
        @csrf
        @method('PATCH')
    </form>
    @if($user->icon_mime_type)
        <form method="POST" action="{{ route('profile.removeicon', $user) }}" id="deleteIcon">
            @csrf
            @method('DELETE')
        </form>
    @endif


    <form action="/logout" method="POST" id="logout">
        @csrf
        @method("DELETE")
    </form>
</x-layout.layout>
