<?php

namespace App\Http\Controllers\Web\Company;

use App\Http\Controllers\BaseController;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends BaseController
{
    public function __construct(private NotificationService $notificationService) {}

    /**
     * Marca o alerta da empresa logado como lido, para ele sair do componente de alertas.
     */
    public function markAsRead(Request $request, string $notification): RedirectResponse
    {
        abort_unless($this->notificationService->markAsRead($request->user('company'), $notification), 404);

        return back();
    }
}
