<?php

namespace App\Models;

use Database\Factories\ServiceOrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Ordem de serviço (base). O destinatário é o cliente ou o pré-cadastro, nunca os dois.
 *
 * Os demais campos e os status fixos entram com a issue #53.
 */
#[Fillable(['company_id', 'client_id', 'client_pre_registration_id'])]
class ServiceOrder extends Model
{
    /** @use HasFactory<ServiceOrderFactory> */
    use HasFactory;

    /**
     * Empresa dona da ordem.
     *
     * @return BelongsTo<Company, $this>
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Cliente da ordem, quando ele já concluiu o cadastro.
     *
     * @return BelongsTo<Client, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Pré-cadastro da ordem, enquanto o cliente não concluiu o cadastro.
     *
     * @return BelongsTo<ClientPreRegistration, $this>
     */
    public function clientPreRegistration(): BelongsTo
    {
        return $this->belongsTo(ClientPreRegistration::class);
    }
}
