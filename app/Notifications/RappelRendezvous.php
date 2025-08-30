<?php
// app/Notifications/RappelRendezvous.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Rendezvous;

class RappelRendezvous extends Notification implements ShouldQueue
{
    use Queueable;

    public $rendezvous;

    public function __construct(Rendezvous $rendezvous)
    {
        $this->rendezvous = $rendezvous;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Rappel: Rendez-vous demain')
            ->line('Vous avez un rendez-vous demain:')
            ->line('Client: ' . $this->rendezvous->client->nom . ' ' . $this->rendezvous->client->prenom)
            ->line('Animal: ' . ($this->rendezvous->animal->nom ?? 'Non spécifié'))
            ->line('Type: ' . $this->rendezvous->type)
            ->line('Heure: ' . $this->rendezvous->date_heure->format('H:i'))
            ->line('Merci de votre confiance!');
    }

    public function toArray($notifiable)
    {
        return [
            'rendezvous_id' => $this->rendezvous->id,
            'client' => $this->rendezvous->client->nom . ' ' . $this->rendezvous->client->prenom,
            'date_heure' => $this->rendezvous->date_heure,
        ];
    }
}