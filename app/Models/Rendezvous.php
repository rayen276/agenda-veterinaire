<?php
// app/Models/Rendezvous.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
class Rendezvous extends Model
{
    use HasFactory;
     protected $table = 'rendezvous';
     



    protected $fillable = [
        'date_heure', 'type', 'statut', 'notes', 
        'client_id', 'animal_id', 'collaborateur_id','veterinaire_id'
    ];
    protected $dates = ['date_heure'];
    protected $casts = [
    'date_heure' => 'datetime',
];

    
    const STATUTS = ['à venir', 'en cours', 'terminé', 'annulé'];
    const TYPES = ['consultation', 'urgence', 'vaccination', 'chirurgie'];

    /**
     * Get the client that owns the Rendezvous
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the animal that owns the Rendezvous
     */
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    /**
     * Get the collaborateur that owns the Rendezvous
     */
    public function collaborateur(): BelongsTo
    {
        return $this->belongsTo(Collaborateur::class);
    }
}