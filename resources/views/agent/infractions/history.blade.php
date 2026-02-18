<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- EN-TÊTE --}}
            <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <a href="{{ route('agent.dashboard') }}" class="text-slate-400 hover:text-blue-600 transition-colors text-sm font-black uppercase tracking-widest flex items-center gap-2 mb-4 group">
                        <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i> Retour
                    </a>
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight">Mon Historique</h2>
                    <p class="text-slate-500 font-medium mt-1">Registre de vos interventions et montants générés.</p>
                </div>
                
                <div class="flex gap-4">
                    {{-- TOTAL INTERVENTIONS --}}
                    <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-slate-100">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Total interventions</span>
                        <span class="text-2xl font-black text-blue-600">{{ $infractions->count() }}</span>
                    </div>
                    {{-- TOTAL AMENDES (Optionnel mais stylé) --}}
                    <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-slate-100">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Valeur cumulée</span>
                        <span class="text-2xl font-black text-slate-900">{{ number_format($infractions->sum('amount'), 0, ',', ' ') }} €</span>
                    </div>
                </div>
            </div>

            {{-- LISTE DES SIGNALEMENTS --}}
            <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-white overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="p-8 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Date & Heure</th>
                                <th class="p-8 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Véhicule</th>
                                <th class="p-8 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Type d'infraction</th>
                                <th class="p-8 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Montant</th>
                                <th class="p-8 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em]">Statut</th>
                                <th class="p-8 text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($infractions as $infraction)
                            <tr class="hover:bg-blue-50/30 transition-all group">
                                {{-- DATE --}}
                                <td class="p-8">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 group-hover:bg-white group-hover:text-blue-600 transition-colors">
                                            <i class="far fa-calendar-alt"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-black text-slate-700">{{ $infraction->created_at->format('d M Y') }}</p>
                                            <p class="text-[11px] text-slate-400 font-bold tracking-tighter">{{ $infraction->created_at->format('H:i') }}</p>
                                        </div>
                                    </div>
                                </td>

                                {{-- VEHICULE --}}
                                <td class="p-8">
                                    <span class="px-4 py-2 bg-slate-900 text-white rounded-xl font-black text-xs uppercase tracking-widest shadow-lg shadow-slate-200">
                                        {{ $infraction->license_plate }}
                                    </span>
                                </td>

                                {{-- TYPE --}}
                                <td class="p-8">
                                    <div>
                                        <p class="font-black text-slate-900 text-sm mb-1">{{ $infraction->type }}</p>
                                        @if($infraction->description)
                                            <p class="text-xs text-slate-400 line-clamp-1 italic max-w-[180px]">{{ $infraction->description }}</p>
                                        @endif
                                    </div>
                                </td>

                                {{-- MONTANT (NOUVEAU) --}}
                                <td class="p-8">
                                    <div class="inline-flex flex-col">
                                        <span class="text-lg font-black text-blue-600 tracking-tight">
                                            {{ number_format($infraction->amount, 2, ',', ' ') }} €
                                        </span>
                                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Tarif appliqué</span>
                                    </div>
                                </td>

                                {{-- STATUT --}}
                                <td class="p-8">
                                    @php
                                        $statusStyle = [
                                            'en_attente' => 'bg-amber-100 text-amber-700 border-amber-200',
                                            'validee' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                            'rejetee' => 'bg-rose-100 text-rose-700 border-rose-200',
                                        ];
                                    @endphp
                                    <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase border {{ $statusStyle[$infraction->status] ?? 'bg-slate-100' }}">
                                        <i class="fas fa-circle text-[6px] mr-1.5 opacity-50"></i>
                                        {{ str_replace('_', ' ', $infraction->status) }}
                                    </span>
                                </td>

                                {{-- ACTIONS --}}
                                <td class="p-8 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('agent.infractions.receipt', $infraction->id) }}" 
                                           class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-black text-slate-600 hover:bg-slate-900 hover:text-white hover:border-slate-900 transition-all shadow-sm group/btn">
                                            <i class="fas fa-file-pdf text-rose-500 group-hover/btn:text-white transition-colors"></i>
                                            REÇU
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="p-24 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-6">
                                            <i class="fas fa-clipboard-list text-3xl text-slate-200"></i>
                                        </div>
                                        <p class="text-slate-400 font-black uppercase tracking-widest text-xs">Aucune archive disponible</p>
                                        <a href="{{ route('agent.infractions.create') }}" class="mt-4 text-blue-600 font-bold text-sm hover:underline italic">Envoyer votre premier rapport ?</a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>