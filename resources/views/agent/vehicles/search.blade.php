<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            {{-- EN-TÊTE --}}
            <div class="mb-10 text-center md:text-left">
                <a href="{{ route('agent.dashboard') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-blue-600 transition-colors text-sm font-black uppercase tracking-widest mb-4 group">
                    <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i> Retour
                </a>
                <h2 class="text-4xl font-black text-slate-900 tracking-tight">Scanner de Plaque</h2>
                <p class="text-slate-500 font-medium">Recherchez instantanément un véhicule et ses antécédents.</p>
            </div>

            {{-- BARRE DE RECHERCHE ULTRA-MODERNE --}}
            <div class="bg-white p-2 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white mb-10">
                <form action="{{ route('agent.vehicles.search') }}" method="GET" class="flex flex-col md:flex-row gap-2">
                    <div class="relative flex-grow">
                        <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none">
                            <i class="fas fa-search text-slate-300"></i>
                        </div>
                        <input type="text" name="license_plate" value="{{ $query ?? '' }}" 
                            placeholder="SAISIR L'IMMATRICULATION..." 
                            class="w-full pl-14 pr-6 py-6 bg-slate-50 border-none rounded-[2rem] font-black uppercase text-slate-900 focus:ring-2 focus:ring-blue-500 transition-all placeholder:text-slate-300 tracking-widest">
                    </div>
                    <button type="submit" class="bg-slate-900 text-white px-10 py-6 md:py-0 rounded-[2rem] font-black text-sm uppercase tracking-widest hover:bg-blue-600 transition-all shadow-lg active:scale-95">
                        Scanner
                    </button>
                </form>
            </div>

            {{-- AFFICHAGE DES RÉSULTATS --}}
            @if(isset($vehicle))
                <div class="bg-white rounded-[3rem] shadow-2xl shadow-slate-200/60 border border-white overflow-hidden animate-fade-in">
                    
                    {{-- En-tête du résultat --}}
                    <div class="bg-slate-900 p-8 text-white flex justify-between items-center">
                        <div>
                            <span class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] block mb-1">Véhicule Identifié</span>
                            <h3 class="text-3xl font-black italic tracking-tighter uppercase">{{ $vehicle->license_plate }}</h3>
                        </div>
                        <div class="text-right">
                            <span class="px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                {{ $vehicle->status }}
                            </span>
                        </div>
                    </div>

                    <div class="p-8 md:p-12">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-12">
                            {{-- Section Véhicule --}}
                            <div class="space-y-4">
                                <h4 class="text-[10px] font-black uppercase text-slate-400 tracking-widest">Détails Techniques</h4>
                                <div class="flex items-center gap-5 p-6 bg-slate-50 rounded-3xl">
                                    <div class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center text-blue-600 text-2xl">
                                        <i class="fas fa-car-side"></i>
                                    </div>
                                    <div>
                                        <p class="font-black text-slate-900 text-xl">{{ $vehicle->brand }}</p>
                                        <p class="text-slate-500 font-bold uppercase text-xs tracking-tighter">{{ $vehicle->model }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Section Propriétaire --}}
                            <div class="space-y-4">
                                <h4 class="text-[10px] font-black uppercase text-slate-400 tracking-widest">Propriétaire enregistré</h4>
                                <div class="flex items-center gap-5 p-6 bg-slate-50 rounded-3xl">
                                    <div class="w-14 h-14 bg-indigo-600 rounded-2xl shadow-lg flex items-center justify-center text-white text-xl font-black">
                                        {{ substr($vehicle->owner->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-black text-slate-900 text-xl">{{ $vehicle->owner->name }}</p>
                                        <p class="text-slate-500 font-medium italic">{{ $vehicle->owner->phone ?? 'Contact non renseigné' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ANTÉCÉDENTS (S'ils existent) --}}
                        @if($vehicle->infractions->count() > 0)
                        <div class="mb-12">
                            <h4 class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-4">Dernières Alertes ({{ $vehicle->infractions->count() }})</h4>
                            <div class="space-y-3">
                                @foreach($vehicle->infractions as $infraction)
                                <div class="flex items-center justify-between p-4 bg-rose-50/50 border border-rose-100 rounded-2xl">
                                    <div class="flex items-center gap-3">
                                        <i class="fas fa-exclamation-circle text-rose-500"></i>
                                        <span class="text-sm font-bold text-slate-700">{{ $infraction->type }}</span>
                                    </div>
                                    <span class="text-[10px] font-bold text-slate-400">{{ $infraction->created_at->format('d/m/Y') }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- ACTION FINALE --}}
                        <a href="{{ route('agent.infractions.create', ['plate' => $vehicle->license_plate]) }}" 
                           class="flex items-center justify-center gap-3 w-full bg-rose-600 hover:bg-rose-700 text-white font-black py-6 rounded-[2rem] transition-all shadow-xl shadow-rose-200 group">
                            <i class="fas fa-gavel group-hover:rotate-12 transition-transform"></i>
                            VERBALISER IMMÉDIATEMENT
                        </a>
                    </div>
                </div>
            @elseif($query)
                {{-- AUCUN RÉSULTAT --}}
                <div class="bg-white p-16 rounded-[3rem] shadow-xl border border-slate-100 text-center animate-pulse">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-question text-3xl text-slate-200"></i>
                    </div>
                    <p class="text-slate-900 font-black text-xl mb-2">Aucun véhicule trouvé</p>
                    <p class="text-slate-500 font-medium mb-8">La plaque <span class="text-blue-600 font-bold uppercase">{{ $query }}</span> n'est pas répertoriée.</p>
                    <a href="{{ route('agent.infractions.create', ['plate' => $query]) }}" class="text-blue-600 font-black text-sm uppercase tracking-widest hover:underline">
                        Signaler quand même ?
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>