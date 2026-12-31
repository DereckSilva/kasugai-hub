<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;

interface NotificationRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Notificações ainda não lidas do destinatário, da mais recente para a mais antiga.
     *
     * @return Collection<int, DatabaseNotification>
     */
    public function unreadFor(Model $notifiable): Collection;

    /**
     * Marca como lida a notificação, só se ela for do destinatário.
     */
    public function markAsReadFor(Model $notifiable, string $notificationId): bool;
}
