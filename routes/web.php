<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    RendezvousController,
    ClientController,
    CollaborateurController,
    AnimalController,
    VisiteController,
    DashboardController,
    ProfileController,
    NotificationController,
    ConfigController,
    DossierController,
    AgendaController,
    UserController,
    DossierMedicalController
   
};

// Page d'accueil (avant login)
Route::get('/', fn() => view('welcome'));

// Dashboard principal (après login)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Routes protégées par "auth"
Route::middleware('auth')->group(function () {

    /*
    |----------------------------------------------------------------------
    | PROFIL UTILISATEUR
    |----------------------------------------------------------------------
    */
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    /*
    |----------------------------------------------------------------------
    | CONFIGURATION ET NOTIFICATIONS (Vétérinaire principal)
    |----------------------------------------------------------------------
    */
    Route::get('/config', [ConfigController::class, 'index'])->name('config.index');
    Route::resource('notifications', NotificationController::class)->except(['show']);
    
    // Gestion des collaborateurs (CRUD complet pour vétérinaire principal)
    Route::resource('collaborateurs', CollaborateurController::class)
         ->only(['create','store','edit','update','destroy']);
    
    // Lecture seule pour tous les autres
    Route::resource('collaborateurs', CollaborateurController::class)
         ->only(['index','show']);

    /*
    |----------------------------------------------------------------------
    | RENDEZ-VOUS (Vétérinaire + Collaborateur)
    |----------------------------------------------------------------------
    */
    Route::get('/rendezvous', [RendezvousController::class, 'index'])->name('rendezvous.index');
    Route::get('/agenda/rendezvous', [RendezvousController::class, 'calendar'])->name('rendezvous.calendar');
    Route::get('/api/rendezvous/calendar', [RendezvousController::class, 'calendarData'])->name('rendezvous.calendar.data');

    // CRUD complet, sauf index déjà défini
   Route::resource('rendezvous', RendezvousController::class)->except(['index'])->parameters([
    'rendezvous' => 'rendezvous'
]);
Route::middleware(['auth'])->group(function () {
    Route::get('/planning', [RendezvousController::class, 'planning'])->name('planning');
    Route::get('/planning/data', [RendezvousController::class, 'planningData'])->name('planning.data');
});



    /*
    |----------------------------------------------------------------------
    | CLIENTS & ANIMAUX
    |----------------------------------------------------------------------
    */
    Route::resource('clients', ClientController::class);
    Route::get('/api/clients/{client}/animals', function (App\Models\Client $client) {
        return response()->json($client->animals);
    })->name('api.clients.animals');
    Route::resource('animals', AnimalController::class);
    Route::get('/clients/{client}/remind', [ClientController::class, 'sendReminder'])->name('clients.remind');


    /*
    |----------------------------------------------------------------------
    | VISITES
    |----------------------------------------------------------------------
    */
    Route::resource('visites', VisiteController::class);
    Route::patch('/visites/{visite}/notes', [VisiteController::class, 'updateNotes'])->name('visites.updateNotes');

    /*
    |----------------------------------------------------------------------
    | DOSSIER MÉDICAL
    |----------------------------------------------------------------------
    */
    Route::get('/dossier-medical', [DossierController::class, 'index'])->name('dossier.index');

    /*
    |----------------------------------------------------------------------
    | AGENDA (Secrétaire)
    |----------------------------------------------------------------------
    */
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');

    /*
    |----------------------------------------------------------------------
    | UTILISATEURS
    |----------------------------------------------------------------------
    */
    Route::get('/users/export', [UserController::class, 'export'])->name('users.export');
    Route::resource('users', UserController::class);

    /*
    |----------------------------------------------------------------------
    | AUTRES PAGES
    |----------------------------------------------------------------------
    */
    Route::view('/privacy', 'privacy')->name('privacy');
    

Route::post('/rendezvous', [RendezvousController::class, 'store'])->name('rendezvous.store');


Route::get('/planning', [RendezvousController::class, 'planning'])->name('planning');
Route::get('/planning/data', [RendezvousController::class, 'planningData'])->name('planning.data');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dossier-medical', [DossierMedicalController::class, 'index'])->name('dossier_medical.index');
    Route::get('/dossier-medical/create', [DossierMedicalController::class, 'create'])->name('dossier_medical.create');
    Route::post('/dossier-medical', [DossierMedicalController::class, 'store'])->name('dossier_medical.store');
    Route::get('/dossier-medical/{dossier}/show', [DossierMedicalController::class, 'show'])->name('dossier_medical.show');
    Route::get('/dossier-medical/{dossier}/edit', [DossierMedicalController::class, 'edit'])->name('dossier_medical.edit');
    Route::put('/dossier-medical/{dossier}', [DossierMedicalController::class, 'update'])->name('dossier_medical.update');
    Route::delete('/dossier-medical/{dossier}', [DossierMedicalController::class, 'destroy'])->name('dossier_medical.destroy');
});



});

// Routes d'authentification Breeze (login/register)
require __DIR__.'/auth.php';
