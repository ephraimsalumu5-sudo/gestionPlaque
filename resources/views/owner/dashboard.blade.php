<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- EN-TÊTE --}}
            <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
                <div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Mon Espace Personnel</h2>
                    <p class="text-slate-500 font-medium">Bienvenue, {{ Auth::user()->name }}. Suivez l'état de vos véhicules et vos infractions.</p>
                </div>
                <div class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-blue-200 flex items-center gap-3">
                    <i class="fas fa-bell animate-pulse"></i>
                    {{ $infractions->where('status', 'en_attente')->count() }} Infraction(s) à régler
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- COLONNE GAUCHE : MES VÉHICULES --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 px-2">
                        <i class="fas fa-car text-blue-500"></i> Mes Véhicules ({{ $vehicles->count() }})
                    </h3>
                    
                    @forelse($vehicles as $vehicle)
                    <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                        <div class="flex justify-between items-start mb-4">
                            <div class="bg-slate-900 text-white px-4 py-1.5 rounded-xl font-mono font-bold text-sm tracking-widest group-hover:bg-blue-600 transition-colors">
                                {{ $vehicle->license_plate }}
                            </div>
                            <span class="px-2 py-1 bg-slate-100 text-slate-400 rounded-lg text-[10px] font-black uppercase tracking-tighter">
                                {{ $vehicle->status }}
                            </span>
                        </div>
                        <h4 class="font-black text-slate-900 text-lg">{{ $vehicle->brand }}</h4>
                        <p class="text-slate-500 text-sm font-medium">{{ $vehicle->model }} • {{ $vehicle->color ?? 'Couleur standard' }}</p>
                        
                        <div class="mt-4 pt-4 border-t border-slate-50 flex justify-between items-center">
                            <span class="text-xs text-slate-400 font-bold uppercase">Infractions liées</span>
                            <span class="text-sm font-black text-slate-900">{{ $vehicle->infractions->count() }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="bg-white p-8 rounded-[2.5rem] border-2 border-dashed border-slate-200 text-center">
                        <p class="text-slate-400 font-medium italic">Aucun véhicule enregistré à votre nom.</p>
                    </div>
                    @endforelse
                </div>

                {{-- COLONNE DROITE : HISTORIQUE DES INFRACTIONS --}}
                <div class="lg:col-span-2 space-y-6">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 px-2">
                        <i class="fas fa-history text-rose-500"></i> Historique des Infractions
                    </h3>
                    
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50">
                                    <th class="px-6 py-5 text-[10px] font-black uppercase text-slate-400 tracking-widest">Détails</th>
                                    <th class="px-6 py-5 text-[10px] font-black uppercase text-slate-400 tracking-widest">Véhicule</th>
                                    <th class="px-6 py-5 text-[10px] font-black uppercase text-slate-400 tracking-widest">Statut</th>
                                    <th class="px-6 py-5 text-[10px] font-black uppercase text-slate-400 tracking-widest text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($infractions as $infraction)
                                <tr class="hover:bg-slate-50/30 transition-colors group">
                                    <td class="px-6 py-5">
                                        <div class="flex flex-col">
                                            <span class="text-slate-900 font-bold">{{ $infraction->type }}</span>
                                            <span class="text-slate-400 text-xs font-medium">{{ $infraction->created_at->format('d/m/Y à H:i') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="font-mono font-bold text-slate-600 bg-slate-100 px-2 py-1 rounded">{{ $infraction->license_plate }}</span>
                                    </td>
                                    <td class="px-6 py-5">
                                        @if($infraction->status === 'payé')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-100 text-emerald-600 rounded-full text-[10px] font-black uppercase">
                                                <i class="fas fa-check-circle"></i> Payé
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-100 text-rose-600 rounded-full text-[10px] font-black uppercase">
                                                <i class="fas fa-clock"></i> En attente
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <a href="{{ route('owner.infractions.receipt', $infraction->id) }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-black text-xs transition-colors">
                                            <i class="fas fa-file-pdf"></i> REÇU
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        @if($infractions->isEmpty())
                        <div class="p-12 text-center">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-shield-alt text-slate-200 text-2xl"></i>
                            </div>
                            <p class="text-slate-400 font-bold italic">Aucune infraction enregistrée. Félicitations !</p>
                        </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>