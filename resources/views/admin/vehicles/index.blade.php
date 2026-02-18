@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold text-slate-800">Parc Automobile</h2>
    <p class="text-slate-500">Liste complète des véhicules et gestion des statuts.</p>
</div>

<div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Véhicule</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Propriétaire</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Statut</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
            @foreach($vehicles as $vehicle)
            <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="px-6 py-4">
                    <div class="font-bold text-slate-700">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
                    <div class="text-xs text-blue-600 font-mono">{{ $vehicle->license_plate }}</div>
                </td>
                <td class="px-6 py-4 text-slate-600 font-medium">
                    {{ $vehicle->owner->name ?? 'Non assigné' }}
                </td>
                <td class="px-6 py-4">
                    @php
                        $statusClasses = [
                            'actif' => 'bg-emerald-100 text-emerald-600',
                            'en_panne' => 'bg-rose-100 text-rose-600',
                            'maintenance' => 'bg-amber-100 text-amber-600'
                        ];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $statusClasses[$vehicle->status] }}">
                        {{ str_replace('_', ' ', $vehicle->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <form action="{{ route('admin.vehicles.updateStatus', $vehicle->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="text-xs border-slate-200 rounded-lg focus:ring-blue-500">
                            <option value="actif" {{ $vehicle->status == 'actif' ? 'selected' : '' }}>Actif</option>
                            <option value="en_panne" {{ $vehicle->status == 'en_panne' ? 'selected' : '' }}>En Panne</option>
                            <option value="maintenance" {{ $vehicle->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection