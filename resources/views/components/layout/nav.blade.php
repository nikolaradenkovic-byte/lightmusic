<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <div>
            <a href="/songs">
                <img src="/images/logowhite.png" alt="Light Music Logo" width="100" height="auto">
            </a>
        </div>

        <div class="flex gap-x-5 items-center">
            @auth
                <a href="/profile/edit">Edit Profile</a>
                <form action="/logout" method="POST">
                    @csrf
                    @method("DELETE")
                    <button data-test="logout-button">Log Out</button>
                </form>
            @endauth
            @guest
                <a href="/login">Sign In</a>
                <a href="/register" class="btn">Register</a>
            @endguest

        </div>
    </div>
</nav>
