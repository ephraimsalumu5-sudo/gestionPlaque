<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FleetPro Admin - Gestion de Flotte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        // Script pour appliquer le mode sombre avant le rendu de la page (évite le flash blanc)
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 transition-colors duration-300">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-72 bg-slate-900 text-white flex flex-col shadow-2xl z-50">
            <div class="p-8 flex items-center gap-3">
                <div class="bg-blue-600 p-2.5 rounded-xl shadow-lg shadow-blue-500/30">
                    <i class="fas fa-truck-fast text-white text-xl"></i>
                </div>
                <span class="text-2xl font-black tracking-tighter uppercase">FleetPro<span class="text-blue-500">.</span></span>
            </div>
            
            <nav class="flex-1 px-6 space-y-2 mt-4">
                {{-- Vue d'ensemble --}}
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-4 px-4 py-3.5 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <i class="fas fa-chart-pie w-5 text-sm"></i>
                    <span class="font-bold text-sm">Vue d'ensemble</span>
                </a>

                {{-- Gérer Utilisateurs --}}
                <a href="{{ route('admin.users.index') }}" 
                   class="flex items-center gap-4 px-4 py-3.5 {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <i class="fas fa-users w-5 text-sm"></i>
                    <span class="font-semibold text-sm">Gérer Utilisateurs</span>
                </a>

                {{-- Enregistrer Véhicule --}}
                <a href="{{ route('admin.vehicles.create') }}" 
                   class="flex items-center gap-4 px-4 py-3.5 {{ request()->routeIs('admin.vehicles.create') ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <i class="fas fa-plus-circle w-5 text-sm"></i>
                    <span class="font-semibold text-sm">Enregistrer Véhicule</span>
                </a>

                {{-- Parc Automobile --}}
                <a href="{{ route('admin.vehicles.index') }}" 
                   class="flex items-center gap-4 px-4 py-3.5 {{ request()->routeIs('admin.vehicles.index') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <i class="fas fa-car w-5 text-sm"></i>
                    <span class="font-semibold text-sm">Parc Automobile</span>
                </a>

                {{-- Paramètres --}}
                <a href="{{ route('admin.settings.index') }}" 
                   class="flex items-center gap-4 px-4 py-3.5 {{ request()->routeIs('admin.settings.index') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all duration-200">
                    <i class="fas fa-cog w-5 text-sm"></i>
                    <span class="font-semibold text-sm">Paramètres</span>
                </a>
            </nav>

            <div class="p-6 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-4 px-4 py-3 text-slate-400 hover:text-red-400 w-full transition-all font-bold text-sm group">
                        <i class="fas fa-sign-out-alt group-hover:translate-x-1 transition-transform"></i>
                        Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col overflow-hidden">
            <header class="h-20 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between px-10 shrink-0 transition-colors">
                <div class="relative w-96">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" placeholder="Recherche rapide..." class="w-full pl-12 pr-4 py-2.5 bg-slate-50 dark:bg-slate-800 dark:text-white border border-slate-100 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none text-sm transition-all">
                </div>

                <div class="flex items-center gap-6">
                    <button onclick="toggleDarkMode()" class="p-2.5 bg-slate-50 dark:bg-slate-800 rounded-xl text-slate-500 dark:text-slate-400 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors border border-slate-100 dark:border-slate-700">
                        <i id="theme-icon" class="fas fa-moon dark:fa-sun"></i>
                    </button>

                    <div class="relative p-2.5 bg-slate-50 dark:bg-slate-800 rounded-xl text-slate-500 dark:text-slate-400 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors border border-slate-100 dark:border-slate-700">
                        <i class="fas fa-bell text-lg"></i>
                        <span class="absolute top-2.5 right-2.5 w-2 h-2 bg-red-500 border-2 border-white dark:border-slate-900 rounded-full"></span>
                    </div>
                    
                    <div class="h-8 w-[1px] bg-slate-200 dark:bg-slate-700"></div>

                    <div class="flex items-center gap-4">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-extrabold text-slate-900 dark:text-white leading-tight">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] uppercase tracking-widest font-bold text-blue-600">Administrateur</p>
                        </div>
                        <div class="w-11 h-11 bg-blue-600 rounded-2xl flex items-center justify-center text-white font-bold shadow-lg shadow-blue-600/30 border-2 border-white dark:border-slate-900">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-10 overflow-y-auto flex-1 scroll-smooth">
                @if(session('success'))
                    <div class="max-w-7xl mx-auto mb-6 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800 text-emerald-600 dark:text-emerald-400 px-6 py-4 rounded-2xl font-bold flex items-center gap-3 transition-colors">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <script>
        const themeIcon = document.getElementById('theme-icon');
        
        // Initialiser l'icône au chargement
        if (document.documentElement.classList.contains('dark')) {
            themeIcon.classList.replace('fa-moon', 'fa-sun');
        }

        function toggleDarkMode() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
                themeIcon.classList.replace('fa-sun', 'fa-moon');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
                themeIcon.classList.replace('fa-moon', 'fa-sun');
            }
        }
    </script>
</body>
</html>