<?php

namespace App\Http\Controllers\Web\Client\Auth;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Auth\ClientLoginRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends BaseController
{
    /**
     * Exibe a tela de login do cliente.
     */
    public function create(): Response
    {
        return Inertia::render('Client/Auth/Login');
    }

    /**
     * Valida os dados do login do cliente.
     *
     * Esboço: a autenticação entra com a issue #50, num Service com o seu
     * Repository, depois que a aplicação estiver ligada ao banco (#71).
     */
    public function store(ClientLoginRequest $request): RedirectResponse
    {
        return back()->withErrors([
            'auth' => 'O login do cliente ainda não está disponível.',
        ]);
    }
}
