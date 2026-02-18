<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Infraction extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont assignables en masse.
     * On ajoute 'amount' pour permettre le stockage du prix automatique.
     */
    protected $fillable = [
        'license_plate',
        'type',
        'amount',
        'description',
        'image_path',
        'user_id',
        'status',
    ];

    /**
     * Relation avec l'agent (User) qui a créé l'infraction.
     * Crucial pour le with('user') dans le contrôleur.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec l'agent (Alias pour la clarté dans l'admin).
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation avec le véhicule via la plaque d'immatriculation.
     * Utile pour récupérer les infos du proprio ou la marque du véhicule.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'license_plate', 'license_plate');
    }
}