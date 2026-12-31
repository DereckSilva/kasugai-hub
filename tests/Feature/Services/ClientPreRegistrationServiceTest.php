<?php

use App\Models\Client;
use App\Models\ClientPreRegistration;
use App\Repositories\Contracts\ClientPreRegistrationRepositoryInterface;
use App\Repositories\Contracts\ClientRepositoryInterface;
use App\Services\ClientPreRegistrationService;

use function Pest\Laravel\mock;

it('uses the existing client when the phone and the e-mail match', function () {
    $client = new Client(['phone' => '11987654321', 'email' => 'maria@email.com']);

    mock(ClientRepositoryInterface::class)->shouldReceive('findByPhone')->with('11987654321')->andReturn($client);
    mock(ClientPreRegistrationRepositoryInterface::class)->shouldNotReceive('firstOrCreateByPhoneAndEmail');

    $recipient = app(ClientPreRegistrationService::class)->recipientFor([
        'name' => 'Maria',
        'email' => 'Maria@Email.com',
        'phone' => '11987654321',
    ]);

    expect($recipient)->toBe($client);
});

it('uses the pre-registration when no client has the phone or the e-mail differs', function (?Client $client) {
    $preRegistration = new ClientPreRegistration;

    mock(ClientRepositoryInterface::class)->shouldReceive('findByPhone')->andReturn($client);
    mock(ClientPreRegistrationRepositoryInterface::class)
        ->shouldReceive('firstOrCreateByPhoneAndEmail')
        ->once()
        ->with(['name' => 'Maria', 'email' => 'outra@email.com', 'phone' => '11987654321'])
        ->andReturn($preRegistration);

    $recipient = app(ClientPreRegistrationService::class)->recipientFor([
        'name' => 'Maria',
        'email' => ' Outra@Email.com ',
        'phone' => '11987654321',
    ]);

    expect($recipient)->toBe($preRegistration);
})->with([
    'no client with the phone' => fn () => null,
    'client with another e-mail' => fn () => new Client(['phone' => '11987654321', 'email' => 'maria@email.com']),
]);
