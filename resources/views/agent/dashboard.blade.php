<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- HEADER AVEC SALUTATIONS --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
                <div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Espace Terrain</h2>
                    <p class="text-slate-500 font-medium mt-1">
                        <span class="inline-flex items-center gap-2">
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                            </span>
                            Patrouille active : <span class="text-slate-900 font-bold ml-1">{{ Auth::user()->name }}</span>
                        </span>
                    </p>
                </div>
                
                <div class="flex items-center gap-4">
                    @if(session('success'))
                        <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-3 rounded-2xl font-bold text-sm shadow-sm flex items-center gap-2 animate-fade-in-down">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    {{-- Bouton de profil rapide --}}
                    <a href="{{ route('profile.edit') }}" class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-900 hover:text-white transition-all shadow-sm">
                        <i class="fas fa-user-cog"></i>
                    </a>
                </div>
            </div>

            {{-- GRILLE D'ACTIONS PRINCIPALES --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                
                {{-- Carte : Recherche --}}
                <a href="{{ route('agent.vehicles.search') }}" class="group relative overflow-hidden bg-white p-1 rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-1 border border-slate-100">
                    <div class="p-8 flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                            <i class="fas fa-search text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight">Rechercher un véhicule</h3>
                        <p class="text-slate-500 text-sm mt-2 font-medium">Vérifiez instantanément la conformité d'une plaque d'immatriculation.</p>
                        <div class="mt-6 flex items-center gap-2 text-blue-600 font-black text-xs uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">
                            Accéder au terminal <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 w-full h-1.5 bg-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                </a>

                {{-- Carte : Signalement --}}
                <a href="{{ route('agent.infractions.create') }}" class="group relative overflow-hidden bg-white p-1 rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-1 border border-slate-100">
                    <div class="p-8 flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-rose-50 text-rose-600 rounded-3xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-rose-600 group-hover:text-white transition-all duration-500">
                            <i class="fas fa-file-invoice text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight">Signaler une infraction</h3>
                        <p class="text-slate-500 text-sm mt-2 font-medium">Rédigez un PV numérique avec preuve photo en moins de 30 secondes.</p>
                        <div class="mt-6 flex items-center gap-2 text-rose-600 font-black text-xs uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">
                            Nouveau rapport <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 w-full h-1.5 bg-rose-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                </a>

            </div>

            {{-- SECTION STATISTIQUES ET HISTORIQUE --}}
            <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 p-8 md:p-12 overflow-hidden relative">
                {{-- Déco en fond --}}
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-slate-50 rounded-full"></div>

                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-10">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-slate-900 text-white flex items-center justify-center shadow-lg">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                            <h3 class="text-2xl font-black text-slate-900 tracking-tight">Résumé d'activité</h3>
                        </div>
                        <a href="{{ route('agent.infractions.history') }}" class="text-xs font-black uppercase text-blue-600 tracking-widest hover:text-blue-800 transition-colors bg-blue-50 px-4 py-2 rounded-xl">
                            Voir l'historique complet <i class="fas fa-chevron-right ml-1"></i>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                        {{-- Stat 1 --}}
                        <div class="bg-slate-50/50 p-8 rounded-[2rem] border border-slate-100 hover:bg-white transition-colors group">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Dernier PV émis</p>
                            @php $last = Auth::user()->infractions()->latest()->first(); @endphp
                            <p class="text-slate-900 font-bold text-lg">
                                {{ $last ? $last->license_plate : 'Aucun' }}
                            </p>
                            <p class="text-slate-400 text-xs mt-1">{{ $last ? $last->created_at->diffForHumans() : 'Aucune activité' }}</p>
                        </div>

                        {{-- Stat 2 --}}
                        <div class="bg-slate-50/50 p-8 rounded-[2rem] border border-slate-100 hover:bg-white transition-colors">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Total Rapports</p>
                            <div class="flex items-center justify-center gap-2">
                                <span class="text-4xl font-black text-slate-900">{{ $reportsCount ?? 0 }}</span>
                                <div class="w-6 h-6 rounded-full bg-emerald-500 text-white text-[8px] flex items-center justify-center">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                            <p class="text-slate-400 text-xs mt-1 italic">PV enregistrés</p>
                        </div>

                        {{-- Stat 3 --}}
                        <div class="bg-slate-50/50 p-8 rounded-[2rem] border border-slate-100 hover:bg-white transition-colors">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Efficacité</p>
                            <span class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase tracking-widest">
                                <i class="fas fa-shield-alt mr-2"></i> Agent Vérifié
                            </span>
                            <p class="text-slate-400 text-xs mt-2">Connecté en tant qu'officier</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        @keyframes fade-in-down {
            0% { opacity: 0; transform: translateY(-10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-down { animation: fade-in-down 0.5s ease-out; }
    </style>
</x-app-layout>