<?php
// app/Notifications/RendezvousModifie.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Rendezvous;

class RendezvousModifie extends Notification implements ShouldQueue
{
    use Queueable;

    public $rendezvous;

    public function __construct(Rendezvous $rendezvous)
    {
        $this->rendezvous = $rendezvous;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Modification de votre rendez-vous')
            ->line('Votre rendez-vous a été modifié:')
            ->line('Client: ' . $this->rendezvous->client->nom . ' ' . $this->rendezvous->client->prenom)
            ->line('Nouvelle date/heure: ' . $this->rendezvous->date_heure->format('d/m/Y H:i'))
            ->line('Type: ' . $this->rendezvous->type)
            ->line('Merci!');
    }

    public function toArray($notifiable)
    {
        return [
            'rendezvous_id' => $this->rendezvous->id,
            'message' => 'Rendez-vous modifié pour ' . $this->rendezvous->client->nom . ' ' . $this->rendezvous->client->prenom,
            'date_heure' => $this->rendezvous->date_heure->format('d/m/Y H:i'),
            'type' => $this->rendezvous->type,
        ];
    }
}