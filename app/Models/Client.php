<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    // Autoriser le mass assignment pour ces champs
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'adresse',
    ];

    public function animals() {
        return $this->hasMany(Animal::class);
    }

    public function rendezvous() {
        return $this->hasMany(Rendezvous::class);
    }
}
