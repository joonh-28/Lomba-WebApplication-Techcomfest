<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('checkout endpoint is rate limited after ten requests', function () {
    foreach (range(1, 10) as $attempt) {
        $this->post(route('customer.checkout.process'), [])->assertStatus(302);
    }

    $this->post(route('customer.checkout.process'), [])->assertStatus(429);
});

test('reset password endpoint is rate limited after five requests', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post(route('password.store'), [])->assertStatus(302);
    }

    $this->post(route('password.store'), [])->assertStatus(429);
});
