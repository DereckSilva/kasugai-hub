<?php

namespace App\Repositories;

use App\Models\ClientPreRegistration;
use App\Repositories\Contracts\ClientPreRegistrationRepositoryInterface;

class ClientPreRegistrationRepository extends BaseRepository implements ClientPreRegistrationRepositoryInterface
{
    public function __construct(ClientPreRegistration $clientPreRegistration)
    {
        parent::__construct($clientPreRegistration);
    }

    public function findByPhoneAndEmail(string $phone, string $email): ?ClientPreRegistration
    {
        return $this->query()->where('phone', $phone)->where('email', $email)->first();
    }

    public function firstOrCreateByPhoneAndEmail(array $attributes): ClientPreRegistration
    {
        return $this->query()->firstOrCreate(
            ['phone' => $attributes['phone'], 'email' => $attributes['email']],
            ['name' => $attributes['name']],
        );
    }
}
