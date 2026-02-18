<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Agent\DashboardController as AgentDashboard;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboard;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User; 
use App\Models\Vehicle; 
use App\Models\Infraction; 
use Illuminate\Support\Facades\Hash; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Accueil public
Route::get('/', function () {
    return view('welcome');
});

/**
 * 2. REDIRECTION DASHBOARD AUTOMATIQUE
 * Décide vers quel espace envoyer l'utilisateur après sa connexion
 */
Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user(); 
    
    if ($user) {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'agent') {
            return redirect()->route('agent.dashboard');
        } elseif (in_array($user->role, ['proprietaire', 'chauffeur'])) {
            return redirect()->route('owner.dashboard');
        }
    }
    
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/**
 * 3. ESPACE ADMINISTRATION (Rôle: admin)
 */
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Accueil Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // --- GESTION DES UTILISATEURS ---
    Route::get('/utilisateurs', function () {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    })->name('users.index');

    Route::get('/utilisateurs/creer', function () {
        return view('admin.users.create');
    })->name('users.create');

    Route::post('/utilisateurs', function (Request $request) {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'role'     => 'required|string',
            'password' => 'required|min:8',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:500',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'role'     => $validated['role'],
            'phone'    => $validated['phone'],
            'address'  => $validated['address'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès !');
    })->name('users.store');

    Route::get('/utilisateurs/{user}/modifier', function (User $user) {
        return view('admin.users.edit', compact('user'));
    })->name('users.edit');

    Route::patch('/utilisateurs/{user}', function (Request $request, User $user) {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'role'    => 'required|string',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update($validated);
        return redirect()->route('admin.users.index')->with('success', 'Profil mis à jour !');
    })->name('users.update');

    // --- GESTION DU PARC AUTOMOBILE ---
    Route::get('/parc-automobile', function () {
        $vehicles = Vehicle::with('owner')->get(); 
        return view('admin.vehicles.index', compact('vehicles'));
    })->name('vehicles.index');

    Route::get('/vehicules/creer', function () {
        $owners = User::whereIn('role', ['chauffeur', 'proprietaire', 'agent'])->get();
        return view('admin.vehicles.create', compact('owners'));
    })->name('vehicles.create');

    Route::post('/vehicules', function (Request $request) {
        $validated = $request->validate([
            'brand'         => 'required|string|max:255',
            'model'         => 'required|string|max:255',
            'license_plate' => 'required|string|unique:vehicles,license_plate',
            'user_id'       => 'required|exists:users,id',
            'status'        => 'required|in:actif,en_panne,maintenance',
        ]);

        Vehicle::create($validated);
        return redirect()->route('admin.vehicles.index')->with('success', 'Véhicule ajouté au parc !');
    })->name('vehicles.store');

    Route::patch('/vehicules/{id}/status', function (Request $request, $id) {
        $validated = $request->validate([
            'status' => 'required|in:actif,en_panne,maintenance'
        ]);
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->update(['status' => $validated['status']]);
        return back()->with('success', 'Statut du véhicule mis à jour !');
    })->name('vehicles.updateStatus');

    // --- GESTION DES INFRACTIONS (CÔTÉ ADMIN) ---
    Route::get('/infractions', function () {
        $infractions = Infraction::with('agent')->latest()->get();
        return view('admin.infractions.index', compact('infractions'));
    })->name('infractions.index');

    Route::patch('/infractions/{infraction}/status', function (Request $request, Infraction $infraction) {
        $validated = $request->validate([
            'status' => 'required|in:validee,rejetee,en_attente'
        ]);
        $infraction->update(['status' => $validated['status']]);
        return back()->with('success', 'Décision enregistrée pour cette infraction !');
    })->name('infractions.updateStatus');

    // --- PARAMÈTRES GÉNÉRAUX ---
    Route::get('/parametres', function () {
        return view('admin.settings.index');
    })->name('settings.index');

    Route::post('/parametres/update', function (Request $request) {
        return back()->with('success', 'Paramètres mis à jour avec succès !');
    })->name('settings.update');
});

/**
 * 4. ESPACE AGENT (Rôle: agent)
 */
Route::middleware(['auth', 'verified', 'agent'])->prefix('agent')->name('agent.')->group(function () {
    
    // Accueil Agent
    Route::get('/dashboard', [AgentDashboard::class, 'index'])->name('dashboard');

    // --- RECHERCHE DE VÉHICULE ---
    Route::get('/recherche', [AgentDashboard::class, 'search'])->name('vehicles.search');

    // --- SIGNALEMENT D'INFRACTION ---
    Route::get('/infraction/creer', [AgentDashboard::class, 'createInfraction'])->name('infractions.create');
    Route::post('/infraction/stocker', [AgentDashboard::class, 'storeInfraction'])->name('infractions.store');
    
    // --- HISTORIQUE ET DOCUMENTS ---
    Route::get('/mon-historique', [AgentDashboard::class, 'history'])->name('infractions.history');
    Route::get('/infraction/{id}/recu', [AgentDashboard::class, 'downloadReceipt'])->name('infractions.receipt');
});

/**
 * 5. ESPACE PROPRIÉTAIRE / CHAUFFEUR (Rôle: proprietaire, chauffeur)
 */
Route::middleware(['auth', 'verified'])->prefix('mon-espace')->name('owner.')->group(function () {
    
    // Dashboard Propriétaire/Chauffeur
    Route::get('/dashboard', [OwnerDashboard::class, 'index'])->name('dashboard');
    
    // Visualisation des infractions (PDF) - On réutilise la méthode de téléchargement de l'agent
    Route::get('/infraction/{id}/recu', [AgentDashboard::class, 'downloadReceipt'])->name('infractions.receipt');
});

/**
 * 6. GESTION DU PROFIL (Commun à tous les utilisateurs connectés)
 */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';