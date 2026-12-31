<?php

namespace App\Observers;

use App\Models\Company;
use App\Notifications\AccountCreated;

class CompanyObserver
{
    /**
     * Avisa no sistema o próprio registro recém-criado que a conta foi criada.
     */
    public function created(Company $company): void
    {
        $company->notify(new AccountCreated);
    }
}
