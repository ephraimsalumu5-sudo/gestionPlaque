@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">
    {{-- Entête --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.users.index') }}" 
           class="w-10 h-10 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-all shadow-sm">
            <i class="fas fa-chevron-left text-xs"></i>
        </a>
        <div>
            <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Nouvel Utilisateur</h2>
            <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Complétez les informations personnelles et professionnelles.</p>
        </div>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-8">
        @csrf

        {{-- SECTION 1 : IDENTITÉ & CONTACT --}}
        <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-800 p-8 transition-colors">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-10 h-10 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl flex items-center justify-center">
                    <i class="fas fa-id-card text-sm"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Informations Personnelles</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2 ml-1">Nom Complet</label>
                    <input type="text" name="name" placeholder="Ex: Moussa Traoré" required 
                        class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-all font-semibold text-slate-900 dark:text-white placeholder:text-slate-300 dark:placeholder:text-slate-600">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2 ml-1">Numéro de Téléphone</label>
                    <input type="tel" name="phone" placeholder="+243 ..." 
                        class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-all font-semibold text-slate-900 dark:text-white placeholder:text-slate-300 dark:placeholder:text-slate-600">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2 ml-1">Adresse de résidence</label>
                    <input type="text" name="address" placeholder="Ville, Quartier, N°" 
                        class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-all font-semibold text-slate-900 dark:text-white placeholder:text-slate-300 dark:placeholder:text-slate-600">
                </div>
            </div>
        </div>

        {{-- SECTION 2 : ACCÈS SYSTÈME --}}
        <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-800 p-8 transition-colors">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-10 h-10 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center">
                    <i class="fas fa-shield-alt text-sm"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Compte & Sécurité</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2 ml-1">Adresse Email</label>
                    <input type="email" name="email" placeholder="email@exemple.com" required 
                        class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-all font-semibold text-slate-900 dark:text-white placeholder:text-slate-300 dark:placeholder:text-slate-600">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2 ml-1">Rôle</label>
                    <div class="relative">
                        <select name="role" required 
                            class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-all font-semibold text-slate-900 dark:text-white appearance-none cursor-pointer">
                            <option value="chauffeur" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">Chauffeur</option>
                            <option value="agent" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">Agent de terrain</option>
                            <option value="proprietaire" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">Propriétaire</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2 ml-1">Mot de passe provisoire</label>
                    <input type="password" name="password" placeholder="Minimum 8 caractères" required 
                        class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 dark:focus:border-blue-400 outline-none transition-all font-semibold text-slate-900 dark:text-white placeholder:text-slate-300 dark:placeholder:text-slate-600">
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-6 pb-10">
            <a href="{{ route('admin.users.index') }}" class="font-bold text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">Annuler</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-2xl font-bold transition-all shadow-xl shadow-blue-500/20 flex items-center gap-3 active:scale-95">
                <i class="fas fa-check-circle"></i>
                Créer l'utilisateur
            </button>
        </div>
    </form>
</div>
@endsection