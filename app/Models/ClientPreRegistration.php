<?php

namespace App\Models;

use Database\Factories\ClientPreRegistrationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Dados do cliente coletados nas ordens de serviço antes de ele concluir o cadastro.
 *
 * É temporário: um por telefone e e-mail, compartilhado pelas ordens de todas as
 * empresas, e apagado quando o cliente conclui o cadastro.
 */
#[Fillable(['name', 'email', 'phone'])]
class ClientPreRegistration extends Model
{
    /** @use HasFactory<ClientPreRegistrationFactory> */
    use HasFactory;

    /**
     * Ordens de serviço que aguardam o cliente concluir o cadastro.
     *
     * @return HasMany<ServiceOrder, $this>
     */
    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }
}
