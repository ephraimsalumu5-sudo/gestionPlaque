<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Infraction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Récupérer les véhicules du propriétaire avec leurs infractions liées
        $vehicles = $user->vehicles()->with('infractions')->get();
        
        // 2. Récupérer toutes les infractions correspondantes aux plaques de ces véhicules
        // On utilise pluck('license_plate') pour obtenir uniquement la liste des numéros de plaque
        $infractions = Infraction::whereIn('license_plate', $vehicles->pluck('license_plate'))
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('owner.dashboard', compact('vehicles', 'infractions'));
    }
}