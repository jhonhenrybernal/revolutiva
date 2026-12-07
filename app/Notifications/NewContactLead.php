<?php

namespace App\Notifications;

use App\Models\ContactLead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewContactLead extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public ContactLead $lead)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Nuevo contacto desde la web: {$this->lead->name}")
            ->replyTo($this->lead->email, $this->lead->name)
            ->greeting('Nuevo contacto desde la landing')
            ->line('Una persona dejó sus datos en el formulario "Hablemos de tu próxima contratación".')
            ->line("**Nombre:** {$this->lead->name}")
            ->line("**Correo:** {$this->lead->email}")
            ->line("**Celular:** +57 {$this->lead->phone}")
            ->line("**Autorizó el tratamiento de datos:** {$this->lead->data_consent_at->format('d/m/Y H:i')}")
            ->action('Escribir por WhatsApp', "https://wa.me/57{$this->lead->phone}")
            ->salutation('Puedes responder este correo para escribirle directamente.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'contact_lead_id' => $this->lead->id,
        ];
    }
}
