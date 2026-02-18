@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Gestion des Infractions</h2>
    <p class="text-slate-500 font-medium">Consultez et validez les signalements terrain.</p>
</div>

<div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/50">
                <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Date & Agent</th>
                <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Véhicule</th>
                <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Infraction</th>
                <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Statut</th>
                <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @foreach($infractions as $infraction)
            <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="p-6">
                    <p class="font-bold text-slate-900">{{ $infraction->created_at->format('d/m/Y H:i') }}</p>
                    <p class="text-xs text-blue-600 font-medium italic">Par: {{ $infraction->agent->name }}</p>
                </td>
                <td class="p-6 font-black text-slate-700 uppercase">{{ $infraction->license_plate }}</td>
                <td class="p-6">
                    <span class="block font-bold text-slate-900">{{ ucfirst($infraction->type) }}</span>
                    @if($infraction->image_path)
                        <a href="{{ asset('storage/' . $infraction->image_path) }}" target="_blank" class="text-[10px] text-blue-500 underline font-bold uppercase">Voir la preuve photo</a>
                    @endif
                </td>
                <td class="p-6">
                    @php
                        $statusClasses = [
                            'en_attente' => 'bg-orange-50 text-orange-600',
                            'validee' => 'bg-emerald-50 text-emerald-600',
                            'rejetee' => 'bg-red-50 text-red-600',
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $statusClasses[$infraction->status] ?? 'bg-slate-50' }}">
                        {{ str_replace('_', ' ', $infraction->status) }}
                    </span>
                </td>
                <td class="p-6 text-right">
                    <div class="flex justify-end gap-2">
                        <form action="{{ route('admin.infractions.updateStatus', $infraction) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="validee">
                            <button class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-colors"><i class="fas fa-check"></i></button>
                        </form>
                        <form action="{{ route('admin.infractions.updateStatus', $infraction) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="rejetee">
                            <button class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-colors"><i class="fas fa-times"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection