<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewDeviceLoginNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $ip,
        public string $userAgent
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nuevo inicio de sesión detectado')
            ->line('Se detectó un inicio de sesión desde un dispositivo no reconocido.')
            ->line('IP: ' . $this->ip)
            ->line('Navegador/Dispositivo: ' . $this->userAgent)
            ->line('Si no fuiste tú, cambia tu contraseña inmediatamente.');
    }
}