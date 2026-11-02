<x-layout.layout>
    <x-form.form title="Register an account" description="Start listening to music today!">
        <form action="/register" method="POST" class="mt-10 space-y-4">
            @csrf

            <x-form.field name="username" label="Username" />
            <x-form.field name="email" label="Email" type="email" />
            <x-form.field name="password" label="Password" type="password" />

            <button type="submit" class="btn mt-2 h-10 w-full" data-test="register-button">Create Account</button>
        </form>
    </x-form.form>
</x-layout.layout>
