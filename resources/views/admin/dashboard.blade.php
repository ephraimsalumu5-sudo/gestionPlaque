@extends('layouts.admin')

@section('content')
{{-- EN-TÊTE DU DASHBOARD --}}
<div class="flex items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Vue d'ensemble</h2>
        <p class="text-slate-500 font-medium">Monitoring global de votre plateforme FLEETPRO.</p>
    </div>
    {{-- Petit indicateur de succès si une action vient d'être faite --}}
    @if(session('success'))
        <div class="bg-emerald-100 text-emerald-700 px-6 py-3 rounded-2xl font-bold text-sm animate-bounce">
            {{ session('success') }}
        </div>
    @endif
</div>

{{-- GRILLE DES CARTES-BOUTONS --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
    
    {{-- Bouton Véhicules (LIEN MIS À JOUR) --}}
    <a href="{{ route('admin.vehicles.index') }}" class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 hover:shadow-xl hover:scale-[1.02] transition-all group flex flex-col items-center text-center">
        <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-[1.5rem] flex items-center justify-center mb-5 group-hover:bg-blue-600 group-hover:text-white transition-colors shadow-sm">
            <i class="fas fa-car-side text-3xl"></i>
        </div>
        <p class="text-slate-500 text-xs font-black uppercase tracking-widest leading-tight">Véhicules<br>Enregistrés</p>
        <div class="mt-4 h-1.5 w-8 bg-blue-100 rounded-full group-hover:w-16 transition-all duration-300"></div>
    </a>

    {{-- Bouton Agents (LIEN MIS À JOUR) --}}
    <a href="{{ route('admin.users.index') }}" class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 hover:shadow-xl hover:scale-[1.02] transition-all group flex flex-col items-center text-center">
        <div class="w-20 h-20 bg-indigo-50 text-indigo-600 rounded-[1.5rem] flex items-center justify-center mb-5 group-hover:bg-indigo-600 group-hover:text-white transition-colors shadow-sm">
            <i class="fas fa-user-check text-3xl"></i>
        </div>
        <p class="text-slate-500 text-xs font-black uppercase tracking-widest leading-tight">Agents<br>sur Terrain</p>
        <div class="mt-4 h-1.5 w-8 bg-indigo-100 rounded-full group-hover:w-16 transition-all duration-300"></div>
    </a>

    {{-- Bouton Maintenance (Route à créer prochainement) --}}
    <a href="#" class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 hover:shadow-xl hover:scale-[1.02] transition-all group flex flex-col items-center text-center opacity-60 hover:opacity-100">
        <div class="w-20 h-20 bg-orange-50 text-orange-600 rounded-[1.5rem] flex items-center justify-center mb-5 group-hover:bg-orange-600 group-hover:text-white transition-colors shadow-sm">
            <i class="fas fa-tools text-3xl"></i>
        </div>
        <p class="text-slate-500 text-xs font-black uppercase tracking-widest leading-tight">Alertes<br>Maintenance</p>
        <div class="mt-4 h-1.5 w-8 bg-orange-100 rounded-full group-hover:w-16 transition-all duration-300"></div>
    </a>

    {{-- Bouton Infractions (LIEN MIS À JOUR) --}}
    <a href="{{ route('admin.infractions.index') }}" class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 hover:shadow-xl hover:scale-[1.02] transition-all group flex flex-col items-center text-center">
        <div class="w-20 h-20 bg-red-50 text-red-600 rounded-[1.5rem] flex items-center justify-center mb-5 group-hover:bg-red-600 group-hover:text-white transition-colors shadow-sm">
            <i class="fas fa-gavel text-3xl"></i>
        </div>
        <p class="text-slate-500 text-xs font-black uppercase tracking-widest leading-tight">Gestion<br>Infractions</p>
        <div class="mt-4 h-1.5 w-8 bg-red-100 rounded-full group-hover:w-16 transition-all duration-300"></div>
    </a>
</div>

{{-- SECTION ACTIVITÉS --}}
<div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10">
    <div class="flex items-center justify-between mb-8">
        <h3 class="text-xl font-extrabold text-slate-900">Journal d'activité système</h3>
        <span class="text-blue-600 bg-blue-50 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider">Temps Réel</span>
    </div>
    
    <div class="space-y-6">
        <div class="flex items-center justify-between p-5 hover:bg-slate-50/80 rounded-2xl transition-all border border-transparent hover:border-slate-100 group">
            <div class="flex items-center gap-5">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm">
                    <i class="fas fa-history text-lg"></i>
                </div>
                <div>
                    <p class="font-bold text-slate-900 leading-tight">Système opérationnel</p>
                    <p class="text-sm text-slate-500 font-medium mt-0.5">Les modules Infractions et Parc Automobile sont synchronisés.</p>
                </div>
            </div>
            <span class="text-xs font-bold text-slate-400 bg-white px-3 py-1.5 rounded-full border border-slate-100">Maintenant</span>
        </div>
    </div>
</div>
@endsection