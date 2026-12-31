<?php

namespace App\Repositories;

use App\Repositories\Contracts\NotificationRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;

class NotificationRepository extends BaseRepository implements NotificationRepositoryInterface
{
    public function __construct(DatabaseNotification $databaseNotification)
    {
        parent::__construct($databaseNotification);
    }

    public function unreadFor(Model $notifiable): Collection
    {
        return $this->unreadQueryFor($notifiable)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
    }

    public function markAsReadFor(Model $notifiable, string $notificationId): bool
    {
        return $this->unreadQueryFor($notifiable)
            ->whereKey($notificationId)
            ->update(['read_at' => now()]) > 0;
    }

    /**
     * @return Builder<DatabaseNotification>
     */
    private function unreadQueryFor(Model $notifiable): Builder
    {
        return $this->query()
            ->whereMorphedTo('notifiable', $notifiable)
            ->whereNull('read_at');
    }
}
