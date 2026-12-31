<?php

namespace App\Http\Controllers\Web\Client\Auth;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Auth\ClientRegisterRequest;
use App\Services\ClientService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class RegisterController extends BaseController
{
    public function __construct(private ClientService $clientService) {}

    /**
     * Exibe a tela de cadastro do cliente.
     */
    public function create(): Response
    {
        return Inertia::render('Client/Auth/Register');
    }

    /**
     * Cadastra o cliente e volta para o login. O aviso de conta criada fica guardado
     * e aparece no componente de alertas depois do login.
     */
    public function store(ClientRegisterRequest $request): RedirectResponse
    {
        $this->clientService->register($request->validated());

        return redirect()->route('client.login');
    }
}
