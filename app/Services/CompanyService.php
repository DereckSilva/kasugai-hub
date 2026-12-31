<?php

namespace App\Services;

use App\Models\Company;
use App\Repositories\Contracts\CompanyRepositoryInterface;

class CompanyService extends BaseService
{
    public function __construct(private CompanyRepositoryInterface $companyRepositoryInterface) {}

    /**
     * Cadastra a empresa pela tela de cadastro (#43).
     *
     * @param  array{name: string, cnpj: string, email: string, password: string}  $attributes
     */
    public function register(array $attributes): Company
    {
        /** @var Company */
        return $this->companyRepositoryInterface->create($attributes);
    }
}
