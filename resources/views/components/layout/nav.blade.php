<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <div>
            <a href="/songs" wire:navigate>
                <img src="/images/logowhite.png" alt="Light Music Logo" width="100" height="auto">
            </a>
        </div>

        <div class="flex gap-x-5 items-center">
            @auth
                @if(Route::is('profile.edit') )
                    <a href="/genres/favorite" wire:navigate>Favorite Genres</a>
                @endif
                <a href="/profile/edit" wire:navigate>Edit Profile</a>
                <a href="/playlists" wire:navigate>Playlists</a>
                <form action="/logout" method="POST">
                    @csrf
                    @method("DELETE")
                    <button data-test="logout-button">Log Out</button>
                </form>
            @endauth
            @guest
                <a href="/login" wire:navigate>Sign In</a>
                <a href="/register" class="btn" wire:navigate>Register</a>
            @endguest

        </div>
    </div>
</nav>
