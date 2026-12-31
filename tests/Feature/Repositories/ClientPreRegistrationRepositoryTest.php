<?php

use App\Models\ClientPreRegistration;
use App\Repositories\ClientPreRegistrationRepository;

it('keeps a single pre-registration for the same phone and e-mail', function () {
    $repository = app(ClientPreRegistrationRepository::class);

    $first = $repository->firstOrCreateByPhoneAndEmail(['name' => 'Maria', 'email' => 'maria@email.com', 'phone' => '11987654321']);
    $second = $repository->firstOrCreateByPhoneAndEmail(['name' => 'Maria Souza', 'email' => 'maria@email.com', 'phone' => '11987654321']);

    expect($second->id)->toBe($first->id);
    expect(ClientPreRegistration::sole()->name)->toBe('Maria');
});

it('creates another pre-registration for the same phone with another e-mail', function () {
    $repository = app(ClientPreRegistrationRepository::class);

    $repository->firstOrCreateByPhoneAndEmail(['name' => 'Maria', 'email' => 'maria@email.com', 'phone' => '11987654321']);
    $repository->firstOrCreateByPhoneAndEmail(['name' => 'Maria', 'email' => 'outra@email.com', 'phone' => '11987654321']);

    expect(ClientPreRegistration::count())->toBe(2);
});

it('finds the pre-registration only by the phone and e-mail together', function () {
    $preRegistration = ClientPreRegistration::factory()->create(['phone' => '11987654321', 'email' => 'maria@email.com']);
    $repository = app(ClientPreRegistrationRepository::class);

    expect($repository->findByPhoneAndEmail('11987654321', 'maria@email.com')?->id)->toBe($preRegistration->id);
    expect($repository->findByPhoneAndEmail('11987654321', 'outra@email.com'))->toBeNull();
});
