<?php

namespace App\Services;

use App\Repositories\Contracts\NotificationRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;

class NotificationService extends BaseService
{
    public function __construct(private NotificationRepositoryInterface $notificationRepositoryInterface) {}

    /**
     * Alertas não lidos do destinatário, no formato do componente de alertas.
     *
     * @return list<array{id: string, title: string, message: string, created_at: string}>
     */
    public function unreadAlertsFor(Model $notifiable): array
    {
        return $this->notificationRepositoryInterface->unreadFor($notifiable)
            ->map(fn (DatabaseNotification $notification): array => [
                'id' => $notification->id,
                'title' => $notification->data['title'],
                'message' => $notification->data['message'],
                'created_at' => $notification->created_at->toIso8601String(),
            ])
            ->values()
            ->all();
    }

    /**
     * Marca o alerta como lido, se ele for do destinatário.
     */
    public function markAsRead(Model $notifiable, string $notificationId): bool
    {
        return $this->notificationRepositoryInterface->markAsReadFor($notifiable, $notificationId);
    }
}
