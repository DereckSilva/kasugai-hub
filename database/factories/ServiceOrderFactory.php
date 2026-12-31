<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\ClientPreRegistration;
use App\Models\Company;
use App\Models\ServiceOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceOrder>
 */
class ServiceOrderFactory extends Factory
{
    /**
     * Define the model's default state: ordem de um cliente já cadastrado.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'client_id' => Client::factory(),
            'client_pre_registration_id' => null,
        ];
    }

    /**
     * Ordem de um cliente que ainda está no pré-cadastro.
     */
    public function forPreRegistration(?ClientPreRegistration $clientPreRegistration = null): static
    {
        return $this->state(fn (array $attributes) => [
            'client_id' => null,
            'client_pre_registration_id' => $clientPreRegistration ?? ClientPreRegistration::factory(),
        ]);
    }
}
