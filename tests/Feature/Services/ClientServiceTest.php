<?php

use App\Models\Client;
use App\Models\ClientPreRegistration;
use App\Repositories\Contracts\ClientPreRegistrationRepositoryInterface;
use App\Repositories\Contracts\ClientRepositoryInterface;
use App\Repositories\Contracts\ServiceOrderRepositoryInterface;
use App\Services\ClientService;

use function Pest\Laravel\mock;

$attributes = [
    'name' => 'Maria Souza',
    'email' => 'maria@email.com',
    'phone' => '11987654321',
    'password' => 'Senha@123',
];

describe('register', function () use ($attributes) {
    it('creates the client with the first access completed when there is no pre-registration', function () use ($attributes) {
        $client = new Client;

        mock(ClientPreRegistrationRepositoryInterface::class)
            ->shouldReceive('findByPhoneAndEmail')->with('11987654321', 'maria@email.com')->andReturnNull()
            ->shouldNotReceive('delete');
        mock(ServiceOrderRepositoryInterface::class)
            ->shouldNotReceive('detachPreRegistration')
            ->shouldNotReceive('attachClient');
        mock(ClientRepositoryInterface::class)
            ->shouldReceive('create')
            ->once()
            ->withArgs(fn (array $data) => $data['email'] === 'maria@email.com' && $data['first_access_completed_at'] !== null)
            ->andReturn($client);

        expect(app(ClientService::class)->register($attributes))->toBe($client);
    });

    it('moves the orders of the matching pre-registration to the new client', function () use ($attributes) {
        $preRegistration = new ClientPreRegistration;
        $client = new Client;

        mock(ClientPreRegistrationRepositoryInterface::class)
            ->shouldReceive('findByPhoneAndEmail')->andReturn($preRegistration)
            ->shouldReceive('delete')->once()->with($preRegistration)->andReturnTrue();
        mock(ServiceOrderRepositoryInterface::class)
            ->shouldReceive('detachPreRegistration')->once()->with($preRegistration)->andReturn([3, 7])
            ->shouldReceive('attachClient')->once()->with([3, 7], $client)->andReturn(2);
        mock(ClientRepositoryInterface::class)->shouldReceive('create')->once()->andReturn($client);

        expect(app(ClientService::class)->register($attributes))->toBe($client);
    });
});

describe('completePreRegistration', function () {
    it('creates the client with the pre-registration data and the chosen password', function () {
        $preRegistration = new ClientPreRegistration(['name' => 'Maria', 'email' => 'maria@email.com', 'phone' => '11987654321']);
        $client = new Client;

        mock(ClientPreRegistrationRepositoryInterface::class)->shouldReceive('delete')->once()->with($preRegistration);
        mock(ServiceOrderRepositoryInterface::class)
            ->shouldReceive('detachPreRegistration')->andReturn([])
            ->shouldNotReceive('attachClient');
        mock(ClientRepositoryInterface::class)
            ->shouldReceive('create')
            ->once()
            ->withArgs(fn (array $data) => $data['name'] === 'Maria'
                && $data['email'] === 'maria@email.com'
                && $data['phone'] === '11987654321'
                && $data['password'] === 'Senha@123')
            ->andReturn($client);

        expect(app(ClientService::class)->completePreRegistration($preRegistration, 'Senha@123'))->toBe($client);
    });
});
