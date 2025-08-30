<?php
// app/Models/Animal.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'espece', 'race', 'date_naissance', 
        'sexe', 'informations_medicales', 'client_id'
    ];

    const ESPECES = ['chien', 'chat', 'rongeur', 'oiseau', 'reptile', 'autre'];
    const SEXES = ['mâle', 'femelle', 'inconnu'];

    /**
     * Get the client that owns the Animal
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get all of the visites for the Animal
     */
    public function visites(): HasMany
    {
        return $this->hasMany(Visite::class);
    }

    /**
     * Get all of the rendezvous for the Animal
     */
    public function rendezvous(): HasMany
    {
        return $this->hasMany(Rendezvous::class);
    }
    public function dossiers()
    {
        return $this->hasMany(DossierMedical::class);
    }
}