<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9; /* Fond gris bleu très clair */
        }

        /* Ombre personnalisée profonde et vive */
        .premium-shadow {
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.08), 
                        0 0 20px 1px rgba(59, 130, 246, 0.03);
        }

        /* Style des inputs au focus pour un effet vif */
        .input-vif:focus {
            background: white !important;
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            transform: translateY(-1px);
        }

        /* Animation au survol de la carte photo */
        .photo-card:hover {
            border-color: #3b82f6 !important;
            background: #eff6ff !important;
            box-shadow: inset 0 0 15px rgba(59, 130, 246, 0.05);
        }

        /* Dégradé sur le bouton principal */
        .btn-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
        .btn-gradient:hover {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        }
    </style>

    <div class="py-12 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            {{-- EN-TÊTE --}}
            <div class="mb-10 px-4 sm:px-0 text-center sm:text-left">
                <a href="{{ route('agent.dashboard') }}" class="inline-flex items-center gap-2 text-blue-600 font-bold text-xs uppercase tracking-[0.2em] mb-4 hover:opacity-70 transition-all">
                    <i class="fas fa-chevron-left text-[10px]"></i> Retour Dashboard
                </a>
                <h2 class="text-4xl font-extrabold text-slate-900 tracking-tight mb-2">Signaler une Infraction</h2>
                <div class="h-1 w-20 bg-blue-500 rounded-full mx-auto sm:mx-0"></div>
            </div>

            {{-- CARTE DU FORMULAIRE --}}
            <div class="bg-white rounded-[3rem] border border-white/60 premium-shadow overflow-hidden">
                <form action="{{ route('agent.infractions.store') }}" method="POST" enctype="multipart/form-data" class="p-8 md:p-14">
                    @csrf

                    <div class="space-y-10">
                        {{-- GRILLE INFOS --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div class="space-y-3">
                                <label class="text-[11px] font-black uppercase text-slate-400 tracking-widest ml-1">Plaque d'immatriculation</label>
                                <input type="text" name="plate" value="{{ $prefilledPlate ?? old('plate') }}" 
                                    class="input-vif w-full bg-slate-50 border-2 border-slate-100 rounded-[1.2rem] p-4 text-slate-900 font-bold transition-all uppercase placeholder:text-slate-300" 
                                    placeholder="AA-123-BB" required>
                            </div>

                            <div class="space-y-3">
                                <label class="text-[11px] font-black uppercase text-slate-400 tracking-widest ml-1">Nature du délit</label>
                                <select name="type" class="input-vif w-full bg-slate-50 border-2 border-slate-100 rounded-[1.2rem] p-4 text-slate-900 font-bold transition-all cursor-pointer" required>
                                    <option value="">Choisir un type...</option>
                                    <option value="Stationnement interdit">Stationnement interdit</option>
                                    <option value="Excès de vitesse">Excès de vitesse</option>
                                    <option value="Défaut d'assurance">Défaut d'assurance</option>
                                    <option value="Feu rouge grillé">Feu rouge grillé</option>
                                    <option value="Autre">Autre</option>
                                </select>
                            </div>
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="space-y-3">
                            <label class="text-[11px] font-black uppercase text-slate-400 tracking-widest ml-1">Description détaillée</label>
                            <textarea name="description" rows="4" 
                                class="input-vif w-full bg-slate-50 border-2 border-slate-100 rounded-[1.8rem] p-6 text-slate-900 font-medium transition-all" 
                                placeholder="Précisez les circonstances de l'infraction..."></textarea>
                        </div>

                        {{-- PHOTO --}}
                        <div class="space-y-3">
                            <label class="text-[11px] font-black uppercase text-slate-400 tracking-widest ml-1">Preuve visuelle</label>
                            <div class="relative group">
                                <input type="file" name="image" id="image" class="hidden" accept="image/*" onchange="previewImage(event)">
                                <label for="image" class="photo-card flex flex-col items-center justify-center w-full h-56 bg-slate-50 border-2 border-dashed border-slate-200 rounded-[2rem] cursor-pointer transition-all overflow-hidden relative">
                                    <div id="preview-placeholder" class="text-center">
                                        <div class="bg-white w-14 h-14 rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-4 text-blue-500">
                                            <i class="fas fa-camera text-xl"></i>
                                        </div>
                                        <p class="text-sm font-extrabold text-slate-600">Capturer une photo</p>
                                        <p class="text-xs text-slate-400 mt-1">Format JPG, PNG supportés</p>
                                    </div>
                                    <img id="image-preview" src="#" alt="Aperçu" class="hidden w-full h-full object-cover">
                                </label>
                            </div>
                        </div>

                        {{-- ACTIONS --}}
                        <div class="pt-6 flex flex-col gap-5">
                            <button type="submit" class="btn-gradient w-full text-white font-black py-5 rounded-[1.5rem] transition-all duration-300 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg shadow-blue-500/20 flex items-center justify-center gap-3 tracking-wide">
                                <i class="fas fa-paper-plane text-sm"></i>
                                TRANSMETTRE LE RAPPORT
                            </button>
                            
                            <a href="{{ route('agent.dashboard') }}" class="w-full text-center py-2 text-rose-500 hover:text-rose-700 text-[10px] font-black uppercase tracking-[0.3em] transition-all hover:letter-spacing-[0.4em]">
                                <i class="fas fa-times-circle mr-1"></i> Abandonner la saisie
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Script inchangé pour la prévisualisation --}}
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            const preview = document.getElementById('image-preview');
            const placeholder = document.getElementById('preview-placeholder');
            reader.onload = function() {
                if (reader.readyState === 2) {
                    preview.src = reader.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                }
            }
            if(event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
</x-app-layout>