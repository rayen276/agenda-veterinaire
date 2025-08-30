<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Collaborateur;
use App\Models\Rendezvous;
use App\Models\Notification;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
{
   
    $periode = $request->get('periode', 'mois');

    
    $selectedDate = $request->input('selectedDate', now()->toDateString());

    
    $startOfMonth = Carbon::parse($selectedDate)->startOfMonth()->startOfWeek();
    $endOfMonth = Carbon::parse($selectedDate)->endOfMonth()->endOfWeek();

    $calendarDays = [];
    for ($date = $startOfMonth->copy(); $date <= $endOfMonth; $date->addDay()) {
        $calendarDays[] = [
            'date' => $date->toDateString(),
            'isCurrentMonth' => $date->month === Carbon::parse($selectedDate)->month,
            'rendezvousCount' => Rendezvous::whereDate('date_heure', $date)->count(),
        ];
    }

    
    $clientsCount = Client::count();
    $collaborateursCount = Collaborateur::count();
    $rendezvousCount = Rendezvous::count();
    $notificationsCount = Notification::count();

   
    $rdvToday = Rendezvous::whereDate('date_heure', Carbon::today())->count();
    $rdvWeek = Rendezvous::whereBetween('date_heure', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();
    $rdvMonth = Rendezvous::whereBetween('date_heure', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])->count();
    $rdvYear = Rendezvous::whereBetween('date_heure', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])->count();

   
    $rendezvousQuery = Rendezvous::with(['client', 'animal'])->orderBy('date_heure');

    
    if ($request->filled('selectedDate')) {
        $rendezvousQuery->whereDate('date_heure', Carbon::parse($selectedDate));
    } else {
       
        switch ($periode) {
            case 'jour':
                $rendezvousQuery->whereDate('date_heure', Carbon::today());
                break;
            case 'semaine':
                $rendezvousQuery->whereBetween('date_heure', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'annee':
                $rendezvousQuery->whereBetween('date_heure', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()]);
                break;
            default:
                $rendezvousQuery->whereBetween('date_heure', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
        }
    }

    $rendezvous = $rendezvousQuery->get();

    // 7. Retourner la vue avec toutes les données
   return view('dashboard', compact(
    'periode',
    'selectedDate',
    'calendarDays',
    'clientsCount',
    'collaborateursCount',
    'rendezvousCount',
    'notificationsCount',
    'rdvToday',
    'rdvWeek',
    'rdvMonth',
    'rdvYear',
    'rendezvous'
))->with('allRendezvous', $rendezvous);

}




    
    public function planning()
    {
        return view('planning'); 
    }

    
    public function planningData()
    {
        $events = Rendezvous::with(['client:id,nom', 'animal:id,nom'])
            ->get()
            ->map(function ($rdv) {
                return [
                    'id'    => $rdv->id,
                    'title' => trim(($rdv->client->nom ?? 'Client') . ' — ' . ($rdv->animal->nom ?? 'Animal') . ' — ' . ($rdv->objet ?? 'RDV')),
                    'start' => Carbon::parse($rdv->date_heure)->toIso8601String(), 
                  
                    'url'   => route('rendezvous.show', $rdv->id), 
                ];
            });

        return response()->json($events);
    }
}



