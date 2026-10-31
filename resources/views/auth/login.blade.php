<x-layout.layout>
    <form action="/login" method="POST">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto">
            <legend class="fieldset-legend">Log In</legend>

            <label class="label" for="username">Username</label>
            <input class="input" name="username" placeholder="Username" id="username" required />
            <x-forms.error name="username" />

            <label class="label" for="password">Password</label>
            <input type="password" class="input" name="password" placeholder="Password" id="password" required />
            <x-forms.error name="password" />

            <button class="btn btn-neutral mt-4">Log In</button>
        </fieldset>
    </form>
</x-layout.layout>
