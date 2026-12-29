<?php

use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Hash;

it('stores the password as a hash', function () {
    $user = User::factory()->create(['password' => 'secret-password']);

    expect($user->password)->not->toBe('secret-password');
    expect(Hash::check('secret-password', $user->password))->toBeTrue();
});

it('casts the email verification date to a date instance', function () {
    $user = User::factory()->create();

    expect($user->fresh()->email_verified_at)->toBeInstanceOf(CarbonInterface::class);
});

it('does not expose the password and remember token when serialized', function () {
    $user = User::factory()->create();

    expect($user->toArray())->not->toHaveKeys(['password', 'remember_token']);
});
