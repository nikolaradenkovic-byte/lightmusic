<x-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <div class="flex items-center justify-start">
            <a href="{{ route('song.recommend') }}" class="flex items-center gap-x-2 text-sm font-medium" wire:navigate>
                <x-icons.arrow-back />
                Back to Songs</a>
        </div>
        @if($user->isArtist())
            <div class="mt-8 space-y-6">
                @if($user->icon_mime_type)
                    <div class="rounded-lg overflow-hidden">
                        <img src="/profile/{{ $user->id }}/icon" alt="" class="w-full aspect-video object-cover">
                    </div>
                @endif
                <h1 class="font-bold text-4xl">{{ $user->username }}</h1>
                <div class="mt-2 flex gap-x-3 items-center">
                    <div class="text-muted-foreground text-sm">{{ $user->created_at->diffForHumans() }}</div>
                    <div class="flex items-center justify-start">
                        @if($user->id !== Auth::id())
                            <form method="POST" action="{{ route('artist.follow', $user) }}">
                                @csrf
                                @php($isFollowing = $user->followers->contains(Auth::user()))
                                <button type="submit" role="submit" class="btn {{ $isFollowing ? 'btn-outlined' : '' }}">{{ $isFollowing ? 'Unfollow' : 'Follow' }}</button>
                            </form>
                        @endif
                    </div>
                    <div class="text-muted-foreground text-sm">{{ $user->follower_count }} Followers</div>
                </div>
            </div>
        @else
            <x-card class="mt-8">
                <p>Profile isn't an artist.</p>
            </x-card>
        @endif
    </div>
</x-layout>
