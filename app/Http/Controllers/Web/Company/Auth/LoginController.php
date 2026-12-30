<?php

namespace App\Http\Controllers\Web\Company\Auth;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Auth\CompanyLoginRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends BaseController
{
    /**
     * Exibe a tela de login da empresa.
     */
    public function create(): Response
    {
        return Inertia::render('Company/Auth/Login');
    }

    /**
     * Valida os dados do login da empresa.
     *
     * Esboço: a autenticação entra com a issue #45, num Service com o seu
     * Repository, depois que a aplicação estiver ligada ao banco (#71).
     */
    public function store(CompanyLoginRequest $request): RedirectResponse
    {
        return back()->withErrors([
            'auth' => 'O login da empresa ainda não está disponível.',
        ]);
    }
}
