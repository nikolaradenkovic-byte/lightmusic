<x-layout>
    <form action="/register" method="POST">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto">
            <legend class="fieldset-legend">Register</legend>

            <label class="label" for="username">Username</label>
            <input class="input" name="username" placeholder="Username" id="username" required />

            <label class="label" for="email">Email</label>
            <input type="email" class="input" name="email" placeholder="Email" id="email" required />

            <label class="label" for="password">Password</label>
            <input type="password" class="input" name="password" placeholder="Password" id="password" required />

            <button class="btn btn-neutral mt-4" data-test="register-button">Register</button>
        </fieldset>
    </form>
</x-layout>
