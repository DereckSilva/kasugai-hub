<?php

namespace App\Repositories\Contracts;

use App\Models\Client;

interface ClientRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Busca o cliente pelo telefone, só com os dígitos.
     */
    public function findByPhone(string $phone): ?Client;
}
