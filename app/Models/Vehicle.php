<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
// Ajout des imports pour éviter les erreurs d'interprétation
use App\Models\User;
use App\Models\Infraction;

class Vehicle extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'brand',
        'model',
        'license_plate',
        'status',
        'user_id',
    ];

    /**
     * Relation : Un véhicule appartient à un utilisateur (Propriétaire/Chauffeur).
     * * @return BelongsTo
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation : Un véhicule possède plusieurs infractions.
     * Le lien se fait via la plaque d'immatriculation présente dans les deux tables.
     * * @return HasMany
     */
    public function infractions(): HasMany
    {
        // 'license_plate' (2ème arg) = clé étrangère dans la table 'infractions'
        // 'license_plate' (3ème arg) = clé locale dans la table 'vehicles'
        return $this->hasMany(Infraction::class, 'license_plate', 'license_plate');
    }
}