<?php

use App\Models\User;

it('registers a user', function () {
    visit('/register')
        ->fill('username', 'johntitor')
        ->fill('email', 'johntitor@gmail.com')
        ->fill('password', 'jtitor123')
        ->press('@register-button')
        ->assertPathIs('/songs');

    expect(User::where('email', 'johntitor@gmail.com')->exists())->toBe(true);
    $this->assertAuthenticated();
});
