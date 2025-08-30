
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Route pour récupérer les animaux d'un client
Route::get('/clients/{client}/animals', function (App\Models\Client $client) {
    return response()->json($client->animals);
});

// Route pour les données de calendrier
Route::get('/rendezvous/calendar', [App\Http\Controllers\RendezvousController::class, 'calendarData'])
    ->name('api.rendezvous.calendar');
    