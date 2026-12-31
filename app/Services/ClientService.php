<?php

namespace App\Services;

use App\Models\Client;
use App\Models\ClientPreRegistration;
use App\Repositories\Contracts\ClientPreRegistrationRepositoryInterface;
use App\Repositories\Contracts\ClientRepositoryInterface;
use App\Repositories\Contracts\ServiceOrderRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ClientService extends BaseService
{
    public function __construct(
        private ClientRepositoryInterface $clientRepositoryInterface,
        private ClientPreRegistrationRepositoryInterface $clientPreRegistrationRepositoryInterface,
        private ServiceOrderRepositoryInterface $serviceOrderRepositoryInterface,
    ) {}

    /**
     * Cadastro do cliente pela tela.
     *
     * Se existe um pré-cadastro com o mesmo telefone e e-mail, ele é absorvido:
     * as ordens dele passam para o novo cliente.
     *
     * @param  array{name: string, email: string, phone: string, password: string}  $attributes
     */
    public function register(array $attributes): Client
    {
        $clientPreRegistration = $this->clientPreRegistrationRepositoryInterface
            ->findByPhoneAndEmail($attributes['phone'], $attributes['email']);

        return $this->createClient($attributes, $clientPreRegistration);
    }

    /**
     * Conclusão do pré-cadastro (primeiro acesso, #48): o cliente nasce com os
     * dados coletados na ordem e a senha que ele escolheu.
     */
    public function completePreRegistration(ClientPreRegistration $clientPreRegistration, string $password): Client
    {
        return $this->createClient([
            'name' => $clientPreRegistration->name,
            'email' => $clientPreRegistration->email,
            'phone' => $clientPreRegistration->phone,
            'password' => $password,
        ], $clientPreRegistration);
    }

    /**
     * Reúne as ordens do pré-cadastro, tira o vínculo, apaga o pré-cadastro, cria o
     * cliente e liga as ordens a ele, tudo na mesma transação.
     *
     * @param  array{name: string, email: string, phone: string, password: string}  $attributes
     */
    private function createClient(array $attributes, ?ClientPreRegistration $clientPreRegistration): Client
    {
        return DB::transaction(function () use ($attributes, $clientPreRegistration): Client {
            $serviceOrderIds = [];

            if ($clientPreRegistration !== null) {
                $serviceOrderIds = $this->serviceOrderRepositoryInterface->detachPreRegistration($clientPreRegistration);
                $this->clientPreRegistrationRepositoryInterface->delete($clientPreRegistration);
            }

            /** @var Client $client */
            $client = $this->clientRepositoryInterface->create([
                ...$attributes,
                'first_access_completed_at' => now(),
            ]);

            if ($serviceOrderIds !== []) {
                $this->serviceOrderRepositoryInterface->attachClient($serviceOrderIds, $client);
            }

            return $client;
        });
    }
}
