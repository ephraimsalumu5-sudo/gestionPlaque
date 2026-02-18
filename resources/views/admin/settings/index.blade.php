@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto">
    {{-- En-tête --}}
    <div class="mb-10 transition-colors">
        <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Paramètres du Système</h2>
        <p class="text-slate-500 dark:text-slate-400 font-medium">Gérez les configurations globales de votre plateforme FleetPro.</p>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Colonne de gauche : Navigation rapide --}}
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-white dark:bg-slate-900 p-6 rounded-[2rem] shadow-sm border border-slate-100 dark:border-slate-800 transition-colors">
                    <ul class="space-y-2">
                        <li>
                            <a href="#general" class="flex items-center gap-3 px-4 py-3 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded-xl font-bold transition-all">
                                <i class="fas fa-sliders-h"></i> Général
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-400 dark:text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl font-semibold transition-all">
                                <i class="fas fa-bell"></i> Notifications
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-400 dark:text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl font-semibold transition-all">
                                <i class="fas fa-shield-alt"></i> Sécurité
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Colonne de droite : Formulaires --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- Section Informations de l'Entreprise --}}
                <div id="general" class="bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-800 transition-colors">
                    <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-6 flex items-center gap-3">
                        <span class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl flex items-center justify-center">
                            <i class="fas fa-building text-sm"></i>
                        </span>
                        Identité de l'entreprise
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest ml-1">Nom de la plateforme</label>
                            <input type="text" name="app_name" value="FleetPro" 
                                class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-500/20 outline-none font-bold text-slate-700 dark:text-white transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest ml-1">Email de contact</label>
                            <input type="email" name="contact_email" value="admin@fleetpro.com" 
                                class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-500/20 outline-none font-bold text-slate-700 dark:text-white transition-all">
                        </div>
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest ml-1">Adresse du siège</label>
                            <textarea rows="2" 
                                class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 border-none rounded-2xl focus:ring-2 focus:ring-blue-500/20 outline-none font-bold text-slate-700 dark:text-white transition-all">Avenue des Transports, Kinshasa, RDC</textarea>
                        </div>
                    </div>
                </div>

                {{-- Section Préférences Système --}}
                <div class="bg-white dark:bg-slate-900 p-8 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-800 transition-colors">
                    <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-6 flex items-center gap-3">
                        <span class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center">
                            <i class="fas fa-cog text-sm"></i>
                        </span>
                        Configuration Système
                    </h3>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-2xl hover:border-blue-200 dark:hover:border-blue-900/50 transition-colors">
                            <div>
                                <p class="font-bold text-slate-700 dark:text-slate-200">Mode Maintenance</p>
                                <p class="text-xs text-slate-400 dark:text-slate-500">Désactiver l'accès client pour les mises à jour.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 dark:bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 dark:after:border-slate-600 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-2xl hover:border-blue-200 dark:hover:border-blue-900/50 transition-colors">
                            <div>
                                <p class="font-bold text-slate-700 dark:text-slate-200">Alertes Carburant</p>
                                <p class="text-xs text-slate-400 dark:text-slate-500">Notifier si un véhicule dépasse son quota.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" checked class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 dark:bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 dark:after:border-slate-600 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Bouton de validation --}}
                <div class="flex justify-end pb-10">
                    <button type="submit" class="bg-blue-600 text-white px-10 py-5 rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-blue-500/30 hover:bg-blue-700 hover:-translate-y-1 active:scale-95 transition-all">
                        Sauvegarder les réglages
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection