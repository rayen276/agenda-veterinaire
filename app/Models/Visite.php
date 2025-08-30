<?php
// app/Models/Visite.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visite extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 'type_soin', 'notes', 'prix', 
        'animal_id', 'collaborateur_id'
    ];

    const TYPES_SOIN = [
        'consultation générale', 'vaccination', 'chirurgie', 
        'urgence', 'analyse', 'dentisterie', 'dermatologie'
    ];

    /**
     * Get the animal that owns the Visite
     */
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    /**
     * Get the collaborateur that owns the Visite
     */
    public function collaborateur(): BelongsTo
    {
        return $this->belongsTo(Collaborateur::class);
    }
}