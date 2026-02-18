@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-100">
    <h2 class="text-2xl font-black text-slate-900 mb-6">Ajouter un véhicule</h2>

    <form action="{{ route('admin.vehicles.store') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Marque & Modèle</label>
            <div class="grid grid-cols-2 gap-4">
                <input type="text" name="brand" placeholder="Ex: Toyota" class="w-full p-4 bg-slate-50 border-none rounded-2xl outline-none focus:ring-2 focus:ring-blue-500/20" required>
                <input type="text" name="model" placeholder="Ex: Hilux" class="w-full p-4 bg-slate-50 border-none rounded-2xl outline-none focus:ring-2 focus:ring-blue-500/20" required>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Plaque d'immatriculation</label>
            <input type="text" name="license_plate" placeholder="AA-123-BB" class="w-full p-4 bg-slate-50 border-none rounded-2xl outline-none focus:ring-2 focus:ring-blue-500/20" required>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Propriétaire assigné</label>
            <select name="user_id" class="w-full p-4 bg-slate-50 border-none rounded-2xl outline-none focus:ring-2 focus:ring-blue-500/20" required>
                @foreach($owners as $owner)
                    <option value="{{ $owner->id }}">{{ $owner->name }} ({{ $owner->role }})</option>
                @endforeach
            </select>
        </div>

        <input type="hidden" name="status" value="actif">

        <button type="submit" class="w-full bg-blue-600 text-white p-5 rounded-2xl font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition-all">
            Enregistrer le véhicule
        </button>
    </form>
</div>
@endsection