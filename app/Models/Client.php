<?php

namespace App\Models;

use App\Observers\ClientObserver;
use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Cliente que acessa com o telefone (o mesmo do WhatsApp) e senha.
 *
 * Um registro por pessoa (e-mail e telefone únicos), ligado às empresas pelas
 * ordens de serviço. Só existe nesta tabela quem concluiu o cadastro; os dados
 * coletados antes disso ficam em ClientPreRegistration.
 */
#[Fillable(['name', 'email', 'phone', 'password', 'first_access_completed_at'])]
#[Hidden(['password', 'remember_token'])]
#[ObservedBy(ClientObserver::class)]
class Client extends Authenticatable
{
    /** @use HasFactory<ClientFactory> */
    use HasFactory, Notifiable;

    /**
     * Ordens de serviço do cliente, de todas as empresas.
     *
     * @return HasMany<ServiceOrder, $this>
     */
    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'phone_verified_at' => 'datetime',
            'first_access_completed_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
