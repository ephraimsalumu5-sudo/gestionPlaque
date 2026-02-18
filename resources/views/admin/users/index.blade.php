@extends('layouts.admin')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">Gestion des Utilisateurs</h2>
        <p class="text-slate-500 dark:text-slate-400 font-medium">Liste complète des agents et administrateurs enregistrés.</p>
    </div>
    
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl font-bold transition-all shadow-lg shadow-blue-500/20 flex items-center gap-2">
            <i class="fas fa-plus-circle"></i>
            Ajouter un utilisateur
        </a>

        <div class="bg-white dark:bg-slate-900 px-4 py-3 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800 transition-colors">
            <span class="text-slate-400 dark:text-slate-500 text-xs font-bold uppercase tracking-widest">Total : </span>
            <span class="text-blue-600 dark:text-blue-400 font-black">{{ $users->count() }}</span>
        </div>
    </div>
</div>

<div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden transition-colors">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-800/50 border-b border-slate-100 dark:border-slate-800">
                    <th class="px-8 py-5 text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Utilisateur</th>
                    <th class="px-8 py-5 text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Rôle</th>
                    <th class="px-8 py-5 text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Date d'inscription</th>
                    <th class="px-8 py-5 text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-800">
                @foreach($users as $user)
                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors group">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-900 dark:text-white">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        @if($user->role === 'admin')
                            <span class="px-3 py-1 rounded-full bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400 text-[10px] font-black uppercase tracking-wider border border-purple-100 dark:border-purple-800">Administrateur</span>
                        @elseif($user->role === 'chauffeur')
                            <span class="px-3 py-1 rounded-full bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 text-[10px] font-black uppercase tracking-wider border border-blue-100 dark:border-blue-800">Chauffeur</span>
                        @elseif($user->role === 'agent')
                            <span class="px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 text-[10px] font-black uppercase tracking-wider border border-emerald-100 dark:border-emerald-800">Agent</span>
                        @elseif($user->role === 'proprietaire')
                            <span class="px-3 py-1 rounded-full bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400 text-[10px] font-black uppercase tracking-wider border border-orange-100 dark:border-orange-800">Propriétaire</span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-[10px] font-black uppercase tracking-wider border border-slate-100 dark:border-slate-700">Non défini</span>
                        @endif
                    </td>
                    <td class="px-8 py-5 text-sm text-slate-500 dark:text-slate-400 font-medium">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-8 py-5 text-right">
                        <div class="flex justify-end items-center">
                            {{-- Seul le bouton Modifier est conservé comme demandé --}}
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-900 dark:bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-600 dark:hover:bg-blue-700 transition-all shadow-lg shadow-slate-200 dark:shadow-none">
                                <i class="fas fa-edit text-[10px]"></i> 
                                Modifier
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection