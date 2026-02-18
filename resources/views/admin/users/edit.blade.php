@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- Bouton Retour --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.users.index') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 transition-all shadow-sm">
            <i class="fas fa-chevron-left text-xs"></i>
        </a>
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Modifier l'utilisateur</h2>
            <p class="text-slate-500 text-sm font-medium">Mise à jour du profil de {{ $user->name }}</p>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')

            {{-- Nom --}}
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Nom complet</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                    class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-semibold text-slate-900">
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Adresse Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                    class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-semibold text-slate-900">
            </div>

            {{-- Rôle --}}
          {{-- Rôle Système --}}
<div>
    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Rôle du membre</label>
    <div class="relative">
        <select name="role" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-semibold text-slate-900 appearance-none">
            <option value="chauffeur" {{ $user->role === 'chauffeur' ? 'selected' : '' }}>Chauffeur</option>
            <option value="agent" {{ $user->role === 'agent' ? 'selected' : '' }}>Agent de terrain</option>
            <option value="proprietaire" {{ $user->role === 'proprietaire' ? 'selected' : '' }}>Propriétaire de véhicule</option>
        </select>
        <i class="fas fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
    </div>
    <p class="mt-2 text-[10px] text-slate-400 font-medium ml-1 italic">* Le rôle Administrateur ne peut pas être modifié ici pour des raisons de sécurité.</p>
</div>

            <div class="pt-4 flex gap-4">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-bold transition-all shadow-xl shadow-blue-500/25 flex items-center justify-center gap-3">
                    <i class="fas fa-check-circle"></i> Enregistrer les modifications
                </button>
                <a href="{{ route('admin.users.index') }}" class="px-8 py-4 text-slate-400 font-bold hover:text-slate-600 transition-colors text-sm flex items-center">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection