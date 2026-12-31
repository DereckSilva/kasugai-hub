<?php

namespace App\Repositories;

use App\Models\Client;
use App\Models\ClientPreRegistration;
use App\Models\ServiceOrder;
use App\Repositories\Contracts\ServiceOrderRepositoryInterface;

class ServiceOrderRepository extends BaseRepository implements ServiceOrderRepositoryInterface
{
    public function __construct(ServiceOrder $serviceOrder)
    {
        parent::__construct($serviceOrder);
    }

    public function detachPreRegistration(ClientPreRegistration $clientPreRegistration): array
    {
        $query = $this->query()->whereBelongsTo($clientPreRegistration);

        /** @var list<int> $serviceOrderIds */
        $serviceOrderIds = $query->clone()->orderBy('id')->pluck('id')->all();

        $query->update(['client_pre_registration_id' => null]);

        return $serviceOrderIds;
    }

    public function attachClient(array $serviceOrderIds, Client $client): int
    {
        return $this->query()
            ->whereKey($serviceOrderIds)
            ->update(['client_id' => $client->id, 'client_pre_registration_id' => null]);
    }
}
