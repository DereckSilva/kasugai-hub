<?php

namespace App\Http\Controllers\Web\Company\Auth;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Auth\CompanyRegisterRequest;
use App\Services\CompanyService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class RegisterController extends BaseController
{
    public function __construct(private CompanyService $companyService) {}

    /**
     * Exibe a tela de cadastro da empresa.
     */
    public function create(): Response
    {
        return Inertia::render('Company/Auth/Register');
    }

    /**
     * Cadastra a empresa e volta para o login. O aviso de conta criada fica guardado
     * e aparece no componente de alertas depois do login.
     */
    public function store(CompanyRegisterRequest $request): RedirectResponse
    {
        $this->companyService->register($request->validated());

        return redirect()->route('login');
    }
}
