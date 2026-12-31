<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Model;

/**
 * Operações de persistência compartilhadas por todos os repositories.
 */
interface BaseRepositoryInterface
{
    /**
     * Cria o registro com os atributos informados.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function create(array $attributes): Model;

    /**
     * Apaga o registro.
     */
    public function delete(Model $model): bool;
}
