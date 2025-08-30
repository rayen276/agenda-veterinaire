<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collaborateur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'role', 'contact', 'disponibilites', 'absences',
    ];

    // Relations avec rendezvous et notifications (optionnel)
    public function rendezvous()
    {
        return $this->hasMany(Rendezvous::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
