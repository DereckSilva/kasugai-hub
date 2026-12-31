<?php

namespace App\Services;

use App\Models\Client;
use App\Models\ClientPreRegistration;
use App\Repositories\Contracts\ClientPreRegistrationRepositoryInterface;
use App\Repositories\Contracts\ClientRepositoryInterface;
use Illuminate\Support\Str;

class ClientPreRegistrationService extends BaseService
{
    public function __construct(
        private ClientRepositoryInterface $clientRepositoryInterface,
        private ClientPreRegistrationRepositoryInterface $clientPreRegistrationRepositoryInterface,
    ) {}

    /**
     * Decide o destinatário da ordem com os dados coletados pela empresa.
     *
     * Se o telefone já é de um cliente com o mesmo e-mail, a ordem vai para ele.
     * Senão, usa o pré-cadastro do telefone e e-mail, criando-o se for o primeiro.
     * Telefone de um cliente com outro e-mail gera um pré-cadastro, que o cliente
     * resolve no primeiro acesso.
     *
     * @param  array{name: string, email: string, phone: string}  $attributes
     */
    public function recipientFor(array $attributes): Client|ClientPreRegistration
    {
        $client = $this->clientRepositoryInterface->findByPhone($attributes['phone']);

        if ($client !== null && Str::lower($client->email) === Str::lower($attributes['email'])) {
            return $client;
        }

        return $this->clientPreRegistrationRepositoryInterface->firstOrCreateByPhoneAndEmail([
            ...$attributes,
            'email' => Str::lower(trim($attributes['email'])),
        ]);
    }
}
