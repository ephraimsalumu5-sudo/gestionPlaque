<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vehicle;
use App\Models\Infraction;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord principal de l'agent.
     */
    public function index()
    {
        $user = Auth::user();
        $reportsCount = Infraction::where('user_id', $user->id)->count();
        
        return view('agent.dashboard', compact('user', 'reportsCount'));
    }

    /**
     * Recherche de véhicule par plaque d'immatriculation.
     */
    public function search(Request $request)
    {
        $vehicle = null;
        $query = $request->input('license_plate');

        if ($request->filled('license_plate')) {
            $vehicle = Vehicle::where('license_plate', 'LIKE', '%' . $query . '%')
                ->with(['owner', 'infractions' => function($q) {
                    $q->latest()->limit(5); 
                }])
                ->first();
        }

        return view('agent.vehicles.search', compact('vehicle', 'query'));
    }

    /**
     * Formulaire de création d'une infraction.
     */
    public function createInfraction(Request $request)
    {
        $prefilledPlate = $request->query('plate');
        return view('agent.infractions.create', compact('prefilledPlate'));
    }

    /**
     * Historique personnel de l'agent.
     */
    public function history()
    {
        $infractions = Infraction::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('agent.infractions.history', compact('infractions'));
    }

    /**
     * Enregistre l'infraction avec MONTANT AUTOMATIQUE.
     */
    public function storeInfraction(Request $request)
    {
        $validated = $request->validate([
            'plate'       => 'required|string|max:20',
            'type'        => 'required|string',
            'description' => 'nullable|string|max:500',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        // --- CONFIGURATION DES TARIFS ---
        $tarifs = [
            'Stationnement interdit' => 50,
            'Excès de vitesse'       => 100,
            'Défaut d\'assurance'     => 500,
            'Feu rouge grillé'       => 100,
            'Autre'                  => 50,
        ];

        // On récupère le montant ou 0 par défaut
        $montant = $tarifs[$validated['type']] ?? 0;

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('infractions', 'public');
        }

        $infraction = Infraction::create([
            'license_plate' => strtoupper($validated['plate']),
            'type'          => $validated['type'],
            'amount'        => $montant, // Assure-toi d'avoir ajouté 'amount' dans $fillable du modèle
            'description'   => $validated['description'],
            'image_path'    => $imagePath,
            'user_id'       => Auth::id(),
            'status'        => 'en_attente',
        ]);

        return redirect()->route('agent.dashboard')
            ->with('success', "L'infraction a été enregistrée. Montant : " . $montant . "FC");
    }

    /**
     * Génère et télécharge le reçu PDF.
     */
    public function downloadReceipt($id)
    {
        $infraction = Infraction::with(['user']) 
            ->where('id', $id)
            ->where('user_id', Auth::id()) 
            ->firstOrFail();

        $vehicle = Vehicle::where('license_plate', $infraction->license_plate)->first();

        $pdf = Pdf::loadView('agent.infractions.receipt', [
            'infraction' => $infraction,
            'vehicle'    => $vehicle,
            'agent'      => Auth::user(),
            'montant'    => $infraction->amount // On passe le montant à la vue PDF
        ]);

        return $pdf->download('recu-' . $infraction->license_plate . '.pdf');
    }
}