<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicule extends Model
{
    protected $fillable = ['plaque', 'marque', 'modele', 'couleur', 'user_id'];

    // Relation : Un véhicule appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}