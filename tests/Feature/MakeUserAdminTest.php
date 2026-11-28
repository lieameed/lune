<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the console can grant admin to an existing account', function () {
    $user = User::factory()->create();

    $this->artisan('user:make-admin', ['email' => $user->email])
        ->expectsOutput("Admin role granted to {$user->email}.")
        ->assertSuccessful();

    expect($user->fresh()->role)->toBe(User::ROLE_ADMIN);
});

test('the console cannot grant admin to a missing account', function () {
    $this->artisan('user:make-admin', ['email' => 'missing@example.com'])
        ->expectsOutput('No account found with that email address.')
        ->assertFailed();
});
