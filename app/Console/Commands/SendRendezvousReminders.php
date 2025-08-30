<?php
// app/Console/Commands/SendRendezvousReminders.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Rendezvous;
use Illuminate\Support\Facades\Notification;
use App\Notifications\RappelRendezvous;

class SendRendezvousReminders extends Command
{
    protected $signature = 'app:send-rendezvous-reminders';
    protected $description = 'Envoyer les rappels de rendez-vous pour le lendemain';

    public function handle()
    {
        $tomorrow = now()->addDay()->startOfDay();
        $rendezvous = Rendezvous::whereDate('date_heure', $tomorrow)
            ->where('statut', 'à venir')
            ->with('client')
            ->get();

        $count = 0;
        foreach ($rendezvous as $rdv) {
            if ($rdv->client && $rdv->client->email) {
                Notification::route('mail', $rdv->client->email)
                    ->notify(new RappelRendezvous($rdv));
                $count++;
            }
        }

        $this->info("{$count} rappels de rendez-vous envoyés avec succès.");
    }
}