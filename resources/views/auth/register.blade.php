<x-layout.layout>
    <div class="flex min-h-[calc(100dvh-4rem)] items-center justify-center px-4">
        <div class="w-full max-w-md">
            <div class="text-center">
                <h1 class="text-3xl font-bold tracking-tight">Register an account</h1>
                <p class="text-muted-foreground mt-1">Start listening to music today.</p>
            </div>

            <form action="/register" method="POST" class="mt-10 space-y-4">
            @csrf

                <div class="space-y-2">
                    <label for="username" class="label">Username</label>
                    <input type="text" class="input" id="username" name="username">
                </div>
                <div class="space-y-2">
                    <label for="email" class="label">Email</label>
                    <input type="email" class="input" id="email" name="email">
                </div>
                <div class="space-y-2">
                    <label for="password" class="label">Password</label>
                    <input type="password" class="input" id="password" name="password">
                </div>

                <button type="submit" class="btn mt-2 h-10 w-full">Create Account</button>
                {{-- 15:34 --}}
            </form>
        </div>
    </div>
</x-layout.layout>
