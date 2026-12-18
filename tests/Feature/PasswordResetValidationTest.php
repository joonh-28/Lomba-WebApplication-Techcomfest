<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('reset password validates token, email and confirmed password', function () {
    $this->post(route('password.store'), [
        'token' => '',
        'email' => 'not-an-email',
        'password' => 'short',
        'password_confirmation' => 'different',
    ])->assertSessionHasErrors(['token', 'email', 'password']);
});
