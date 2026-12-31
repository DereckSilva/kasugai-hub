<?php

namespace App\Http\Middleware;

use App\Services\NotificationService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    public function __construct(private NotificationService $notificationService) {}

    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'notifications' => fn (): array => $this->notificationsFor($request),
        ];
    }

    /**
     * Alertas não lidos de quem está logado na área da página: o cliente nas
     * páginas de /cliente, a empresa nas demais.
     *
     * @return list<array{id: string, title: string, message: string, created_at: string}>
     */
    private function notificationsFor(Request $request): array
    {
        $guard = $request->is('cliente', 'cliente/*') ? 'client' : 'company';
        $notifiable = $request->user($guard);

        if ($notifiable === null) {
            return [];
        }

        return $this->notificationService->unreadAlertsFor($notifiable);
    }
}
