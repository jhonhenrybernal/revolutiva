<?php

namespace App\Notifications;

use App\Models\OrganizationRegistrationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrganizationRegistrationLink extends Notification
{
    use Queueable;

    public function __construct(public OrganizationRegistrationRequest $registrationRequest, public string $url) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Completa tu solicitud para Revolutiva')
            ->greeting("Hola, {$this->registrationRequest->owner_name}")
            ->line("Recibimos la solicitud para {$this->registrationRequest->organization_name}.")
            ->line('Confirma tu correo y define la contraseña de la cuenta administradora para enviar la solicitud a revisión.')
            ->action('Completar registro', $this->url)
            ->line('Después de completar este paso, el equipo de Revolutiva revisará la solicitud y preparará manualmente la organización.')
            ->salutation('Equipo Revolutiva');
    }
}
