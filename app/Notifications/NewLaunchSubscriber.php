<?php

namespace App\Notifications;

use App\Models\LaunchSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewLaunchSubscriber extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public LaunchSubscriber $subscriber)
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
            ->subject("Nueva inscripción al lanzamiento de THiNK OS: {$this->subscriber->name}")
            ->replyTo($this->subscriber->email, $this->subscriber->name)
            ->greeting('Nueva inscripción al lanzamiento de THiNK OS')
            ->line('Una persona pidió que le avisemos cuando el demo de THiNK OS esté disponible.')
            ->line("**Nombre:** {$this->subscriber->name}")
            ->line("**Correo:** {$this->subscriber->email}")
            ->line("**Autorizó el tratamiento de datos:** {$this->subscriber->data_consent_at->format('d/m/Y H:i')}")
            ->salutation('La lista completa está en la tabla launch_subscribers.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'launch_subscriber_id' => $this->subscriber->id,
        ];
    }
}
