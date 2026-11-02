<?php

use App\Models\User;

it('logs in a user', function () {
    $user = User::factory()->create(['password' => 'jtitor123']);

    visit('/login')
        ->fill('username', $user->username)
        ->fill('password', 'jtitor123')
        ->click('@login-button')
        ->assertPathIs('/songs');

    $this->assertAuthenticated();

});

it('logs out a user', function () {
    $user = User::factory()->create(['password' => 'jtitor123']);

    $this->actingAs($user);

    visit('/songs')->click('@logout-button');

    $this->assertGuest();

});
