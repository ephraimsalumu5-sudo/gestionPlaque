import React, { useState } from 'react';
import { 
  LayoutDashboard, 
  Users, 
  Truck, 
  MapPin, 
  ClipboardList, 
  Settings, 
  LogOut, 
  Bell, 
  Search,
  ChevronRight
} from 'lucide-react';

const AdminDashboard = () => {
  const [activeTab, setActiveTab] = useState('dashboard');

  // Menu de navigation
  const menuItems = [
    { id: 'dashboard', label: 'Tableau de bord', icon: <LayoutDashboard size={20} /> },
    { id: 'chauffeurs', label: 'Gestion Chauffeurs', icon: <Users size={20} /> },
    { id: 'vehicules', label: 'Flotte Véhicules', icon: <Truck size={20} /> },
    { id: 'missions', label: 'Missions & Trajets', icon: <MapPin size={20} /> },
    { id: 'rapports', label: 'Rapports d\'activité', icon: <ClipboardList size={20} /> },
  ];

  // Données factices pour les activités récentes
  const recentActivities = [
    { id: 1, driver: "Marc Antoine", action: "Mission terminée", time: "Il y a 10 min", status: "success" },
    { id: 2, driver: "Julie Somme", action: "Nouveau véhicule enregistré", time: "Il y a 45 min", status: "info" },
    { id: 3, driver: "Kevin Driver", action: "Retard signalé - Panne", time: "Il y a 1h", status: "error" },
  ];

  return (
    <div className="flex h-screen bg-slate-50 font-sans text-slate-900">
      
      {/* SIDEBAR GAUCHE */}
      <aside className="w-64 bg-slate-900 text-white flex flex-col shadow-xl">
        <div className="p-6 flex items-center gap-3">
          <div className="bg-blue-600 p-2 rounded-lg">
            <Truck size={24} className="text-white" />
          </div>
          <span className="text-xl font-extrabold tracking-tight">FLEETPRO <span className="text-blue-500">.</span></span>
        </div>

        <nav className="flex-1 px-4 py-6 space-y-2">
          {menuItems.map((item) => (
            <button
              key={item.id}
              onClick={() => setActiveTab(item.id)}
              className={`w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all ${
                activeTab === item.id 
                ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/20' 
                : 'text-slate-400 hover:bg-slate-800 hover:text-white'
              }`}
            >
              <div className="flex items-center gap-3">
                {item.icon}
                <span className="font-semibold text-sm">{item.label}</span>
              </div>
              {activeTab === item.id && <ChevronRight size={16} />}
            </button>
          ))}
        </nav>

        <div className="p-4 border-t border-slate-800">
          <button className="flex items-center gap-3 text-slate-400 hover:text-red-400 px-4 py-3 w-full transition-colors">
            <LogOut size={20} />
            <span className="text-sm font-semibold">Déconnexion</span>
          </button>
        </div>
      </aside>

      {/* ZONE DE CONTENU PRINCIPALE */}
      <main className="flex-1 flex flex-col overflow-hidden">
        
        {/* HEADER TOP BAR */}
        <header className="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8">
          <div className="relative w-96">
            <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={18} />
            <input 
              type="text" 
              placeholder="Rechercher un chauffeur, un véhicule..." 
              className="w-full pl-10 pr-4 py-2 bg-slate-100 border-none rounded-lg focus:ring-2 focus:ring-blue-500 text-sm"
            />
          </div>

          <div className="flex items-center gap-6">
            <div className="relative cursor-pointer">
              <Bell size={22} className="text-slate-600" />
              <span className="absolute -top-1 -right-1 bg-red-500 w-4 h-4 rounded-full text-[10px] flex items-center justify-center text-white font-bold">3</span>
            </div>
            <div className="flex items-center gap-3 border-l pl-6 border-slate-200">
              <div className="text-right">
                <p className="text-sm font-bold text-slate-900">Admin Panel</p>
                <p className="text-xs text-slate-500">Super Administrateur</p>
              </div>
              <div className="w-10 h-10 bg-slate-200 rounded-full border border-slate-300"></div>
            </div>
          </div>
        </header>

        {/* CONTENU DYNAMIQUE */}
        <div className="p-8 overflow-y-auto">
          <div className="flex items-center justify-between mb-8">
            <h2 className="text-2xl font-bold text-slate-900 capitalize">{activeTab.replace('-', ' ')}</h2>
            <button className="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition-all shadow-md">
              + Nouvelle Mission
            </button>
          </div>

          {/* STATS RAPIDES */}
          <div className="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            {[
              { label: 'Chauffeurs Actifs', val: '24', color: 'text-green-600' },
              { label: 'Véhicules en route', val: '18', color: 'text-blue-600' },
              { label: 'Alerte Maintenance', val: '3', color: 'text-red-600' },
              { label: 'Missions du jour', val: '42', color: 'text-indigo-600' },
            ].map((stat, i) => (
              <div key={i} className="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <p className="text-slate-500 text-xs font-bold uppercase tracking-wider">{stat.label}</p>
                <p className={`text-3xl font-black mt-2 ${stat.color}`}>{stat.val}</p>
              </div>
            ))}
          </div>

          {/* SECTION ACTIVITÉS RÉCENTES */}
          <div className="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 className="text-lg font-bold text-slate-900 mb-6">Activités de la flotte en temps réel</h3>
            <div className="space-y-6">
              {recentActivities.map((act) => (
                <div key={act.id} className="flex items-center justify-between py-2 border-b border-slate-50 last:border-0">
                  <div className="flex items-center gap-4">
                    <div className={`w-10 h-10 rounded-full flex items-center justify-center ${
                      act.status === 'success' ? 'bg-green-100 text-green-600' : 
                      act.status === 'error' ? 'bg-red-100 text-red-600' : 'bg-blue-100 text-blue-600'
                    }`}>
                      <Users size={18} />
                    </div>
                    <div>
                      <p className="text-sm font-bold text-slate-800">{act.driver}</p>
                      <p className="text-xs text-slate-500">{act.action}</p>
                    </div>
                  </div>
                  <span className="text-xs font-medium text-slate-400 bg-slate-100 px-3 py-1 rounded-full">{act.time}</span>
                </div>
              ))}
            </div>
          </div>
        </div>
      </main>
    </div>
  );
};

export default AdminDashboard;