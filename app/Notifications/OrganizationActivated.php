<?php

namespace App\Notifications;

use App\Models\OrganizationRegistrationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrganizationActivated extends Notification
{
    use Queueable;

    public function __construct(public OrganizationRegistrationRequest $registrationRequest, public string $loginUrl) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Tu organización ya está activa en Revolutiva')
            ->greeting("Hola, {$this->registrationRequest->owner_name}")
            ->line("La organización {$this->registrationRequest->organization_name} ya está preparada.")
            ->line('Ya puedes iniciar sesión y completar el perfil de tu organización e invitar a tu equipo.')
            ->action('Iniciar sesión', $this->loginUrl);
    }
}
