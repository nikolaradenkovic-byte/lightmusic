<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <div>
            <a href="{{ route('song.recommend') }}" wire:navigate>
                <img src="/images/logowhite.png" alt="Light Music Logo" width="100" height="auto">
            </a>
        </div>

        <div class="flex gap-x-5 items-center">
            @auth
                <form action="{{ route('song.search') }}" method="GET" class="flex gap-x-3 items-center">
                    <x-form.field name="q" type="search" placeholder="Search songs..." :value="request('q')" class="flex items-center"/>
                    <button type="submit" class="btn">Search</button>
                </form>
                @can('view-admin')
                    <a href="{{ route('genre.index') }}" class="btn btn-outlined whitespace-nowrap shrink-0" wire:navigate>Genres</a>
                @endcan
                @can('view-artist')
                    <a href="{{ route('song.index') }}" class="btn btn-outlined whitespace-nowrap shrink-0" wire:navigate>Upload</a>
                    <a href="{{ route('album.index') }}" class="btn btn-outlined whitespace-nowrap shrink-0" wire:navigate>Publish Albums</a>
                @endcan
                <a href="{{ route('playlist.index') }}" class="btn btn-outlined whitespace-nowrap shrink-0" wire:navigate>Playlists</a>
                <a href="{{ route('album.all') }}" class="btn btn-outlined whitespace-nowrap shrink-0" wire:navigate>Albums</a>
                <a href="{{ route('profile.edit') }}" class="btn btn-outlined whitespace-nowrap shrink-0" wire:navigate>Profile</a>
            @endauth
            @guest
                <a href="/login" wire:navigate>Sign In</a>
                <a href="/register" class="btn" wire:navigate>Register</a>
            @endguest

        </div>
    </div>
</nav>
