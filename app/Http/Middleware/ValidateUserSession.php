<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Valida a sessão de quem está autenticado no guard da área: "company" (empresa)
 * ou "client" (cliente). Uso: `user.session:company` e `user.session:client`.
 *
 * Esboço: a busca no Redis, a busca no banco e a gravação no Redis ainda não
 * estão implementadas. Ao implementar, mover essas operações para um Service
 * com o seu Repository, deixando no middleware apenas o fluxo e as respostas.
 *
 * Fluxo previsto:
 * 1. Sem login no guard: redireciona para o login da área.
 * 2. Sessão encontrada no Redis: segue a requisição.
 * 3. Não encontrada no Redis: busca a empresa ou o cliente no banco.
 * 4. Não encontrado no banco: encerra a sessão e volta para o login da área com o erro.
 * 5. Encontrado no banco: grava a sessão no Redis e segue a requisição.
 */
class ValidateUserSession
{
    /**
     * Rota de login de cada guard.
     *
     * @var array<string, string>
     */
    private const array LOGIN_ROUTES = [
        'company' => 'login',
        'client' => 'client.login',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $guard): Response
    {
        if (! Auth::guard($guard)->check()) {
            return redirect()->route(self::LOGIN_ROUTES[$guard]);
        }

        if ($this->hasSessionInRedis($request)) {
            return $next($request);
        }

        if (! $this->userExistsInDatabase($request)) {
            return $this->redirectToLoginWithError($request, $guard, __('Usuário não existe.'));
        }

        $this->storeSessionInRedis($request);

        return $next($request);
    }

    /**
     * Esboço: sempre considera que a sessão não está no Redis.
     */
    private function hasSessionInRedis(Request $request): bool
    {
        return false;
    }

    /**
     * Esboço: sempre considera que o usuário existe no banco.
     */
    private function userExistsInDatabase(Request $request): bool
    {
        return true;
    }

    /**
     * Esboço: ainda não grava nada no Redis.
     */
    private function storeSessionInRedis(Request $request): void
    {
        //
    }

    /**
     * Encerra a sessão atual e volta para o login exibindo o erro.
     */
    private function redirectToLoginWithError(Request $request, string $guard, string $message): RedirectResponse
    {
        Auth::guard($guard)->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route(self::LOGIN_ROUTES[$guard])->withErrors(['user' => $message]);
    }
}
