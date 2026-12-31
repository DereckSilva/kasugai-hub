<?php

namespace App\Observers;

use App\Models\Client;
use App\Notifications\AccountCreated;

class ClientObserver
{
    /**
     * Avisa no sistema o próprio registro recém-criado que a conta foi criada.
     */
    public function created(Client $client): void
    {
        $client->notify(new AccountCreated);
    }
}
