<?php

namespace App\Repositories\Contracts;

use App\Models\Client;
use App\Models\ClientPreRegistration;

interface ServiceOrderRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Tira o pré-cadastro das ordens ligadas a ele.
     *
     * @return list<int> ids das ordens que estavam ligadas ao pré-cadastro
     */
    public function detachPreRegistration(ClientPreRegistration $clientPreRegistration): array;

    /**
     * Liga as ordens ao cliente.
     *
     * @param  list<int>  $serviceOrderIds
     */
    public function attachClient(array $serviceOrderIds, Client $client): int;
}
