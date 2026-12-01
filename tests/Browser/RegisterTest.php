<?php

it('registers a user', function () {
    visit('/register')
        ->fill('username', 'johntitor')
        ->fill('email', 'johntitor@gmail.com')
        ->fill('password', 'jtitor123')
        ->click('@register-button')
        ->assertPathIs('/genres/favorite');

    $this->assertAuthenticated();

    expect(Auth::user())->toMatchArray([
        'username' => 'johntitor',
        'email' => 'johntitor@gmail.com',
    ]);

});

it('requires a valid email', function () {
    visit('/register')
        ->fill('username', 'johntitor')
        ->fill('email', 'johntitor1')
        ->fill('password', 'jtitor123')
        ->click('@register-button')
        ->assertPathIs('/register');
});
