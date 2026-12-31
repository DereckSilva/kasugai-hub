<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Aviso de conta criada, exibido no componente de alertas do sistema.
 */
class AccountCreated extends Notification
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array{title: string, message: string}
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Conta criada',
            'message' => "Bem-vindo ao Kasugai Hub, {$notifiable->name}! Seu cadastro foi concluído.",
        ];
    }
}
