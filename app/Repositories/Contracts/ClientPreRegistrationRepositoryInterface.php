<?php

namespace App\Repositories\Contracts;

use App\Models\ClientPreRegistration;

interface ClientPreRegistrationRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Busca o pré-cadastro do telefone e e-mail.
     */
    public function findByPhoneAndEmail(string $phone, string $email): ?ClientPreRegistration;

    /**
     * Devolve o pré-cadastro do telefone e e-mail, criando-o se ainda não existir.
     *
     * @param  array{name: string, email: string, phone: string}  $attributes
     */
    public function firstOrCreateByPhoneAndEmail(array $attributes): ClientPreRegistration;
}
