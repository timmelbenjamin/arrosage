<x-app-layout>
    <div class="fixed inset-0 mx-auto w-full max-w-[450px] h-[100dvh] bg-slate-50 flex flex-col overflow-hidden overscroll-none">

        <header class="flex-none p-6 pb-2 bg-slate-50 z-20">
            <div class="flex items-center gap-4 mb-2">
                <a href="{{ route('zones.show', $zone->id) }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl text-slate-400 shadow-sm border border-slate-100 active:scale-95 transition-transform">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2 text-[9px] font-black text-slate-400 uppercase tracking-widest">
                        <i class="fa-solid fa-layer-group text-blue-500"></i>
                        <span>Dans : {{ $zone->nom }}</span>
                    </div>
                    <h1 class="text-xl font-black text-slate-800 tracking-tight">Nouvelle Sous-Zone</h1>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 scrollbar-hide">
            <form action="{{ route('sous-zones.store', $zone->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 pb-12">
                @csrf

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase text-slate-400 pl-1">Nom</label>
                        <input type="text" id="nomInput" name="nom" 
                            value="{{ old('nom', $nom ?? '') }}" 
                            placeholder="Ex: Massif" required
                            class="w-full rounded-2xl border-none shadow-sm bg-white p-4 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase text-slate-400 pl-1">Type d'espace</label>
                        <div class="relative">
                            <select name="type_espace" id="typeInput" required
                                class="w-full rounded-2xl border-none shadow-sm bg-white p-4 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 appearance-none cursor-pointer">
                                <option value="" disabled {{ empty($type_espace) ? 'selected' : '' }}>Choisir...</option>
                                <option value="PELOUSE" {{ (old('type_espace', $type_espace ?? '') == 'PELOUSE') ? 'selected' : '' }}>🌱 Pelouse</option>
                                <option value="FLORAL" {{ (old('type_espace', $type_espace ?? '') == 'FLORAL') ? 'selected' : '' }}>🌸 Massif</option>
                                <option value="ARBRE" {{ (old('type_espace', $type_espace ?? '') == 'ARBRE') ? 'selected' : '' }}>🌳 Arbre</option>
                            </select>
                            <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-300">
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-slate-400 pl-1">Surface (m²)</label>
                    <input type="number" id="surfaceInput" name="surface_m2" 
                        value="{{ old('surface_m2', $surface ?? '') }}" 
                        placeholder="Ex: 50" required
                        class="w-full rounded-2xl border-none shadow-sm bg-white p-4 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-slate-400 pl-1">Emplacement</label>
                    <input type="hidden" name="position" value="{{ old('position', $position ?? '') }}">

                    @if(isset($position) && $position)
                        <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-emerald-800">Zone tracée</p>
                                    <p class="text-[10px] text-emerald-600 uppercase font-bold">Prêt</p>
                                </div>
                            </div>
                            <a href="#" id="btnMapEdit" class="text-xs font-bold text-emerald-600 underline">Modifier</a>
                        </div>
                    @else
                        <a href="#" id="btnMap" class="flex items-center justify-between p-5 bg-white rounded-3xl shadow-sm border border-slate-100 hover:border-blue-500 group active:bg-blue-50 transition-all">
                            <span class="font-bold text-slate-700 group-active:text-blue-600">Dessiner sur la carte</span>
                            <i class="fa-solid fa-map-location-dot text-blue-200 group-active:text-blue-600 text-xl"></i>
                        </a>
                    @endif
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-slate-400 pl-1">Photo</label>
                    <label class="relative border-2 border-dashed border-slate-300 rounded-3xl p-6 flex flex-col items-center justify-center gap-2 text-slate-400 bg-white/50 active:bg-white active:border-blue-500 cursor-pointer transition-all">
                        <i class="fa-solid fa-camera text-2xl mb-1"></i>
                        <span class="text-[10px] font-bold uppercase text-center" id="fileName">Ajouter une photo</span>
                        <input type="file" name="image" id="imageInput" class="hidden" accept="image/*">
                    </label>
                </div>

                <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-[2rem] p-6 text-white shadow-xl shadow-blue-200">
                    <div class="flex items-center gap-2 mb-6 opacity-80">
                        <i class="fa-solid fa-droplet"></i>
                        <h4 class="font-bold text-xs uppercase tracking-widest">Seuils d'humidité</h4>
                    </div>
                    <div class="flex items-center justify-between gap-8">
                        <div class="text-center">
                            <input type="number" id="seuilBasInput" name="seuil_bas" value="{{ old('seuil_bas', $seuil_bas ?? 20) }}" class="bg-transparent border-none text-3xl font-black w-20 text-center focus:ring-0 p-0 placeholder-white/50">
                            <p class="text-[9px] uppercase font-bold opacity-60 mt-1">Min %</p>
                        </div>
                        <div class="h-10 w-px bg-white/20"></div>
                        <div class="text-center">
                            <input type="number" id="seuilHautInput" name="seuil_haut" value="{{ old('seuil_haut', $seuil_haut ?? 80) }}" class="bg-transparent border-none text-3xl font-black w-20 text-center focus:ring-0 p-0 placeholder-white/50">
                            <p class="text-[9px] uppercase font-bold opacity-60 mt-1">Max %</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-slate-900 text-white font-black uppercase tracking-widest py-4 rounded-2xl shadow-lg active:scale-95 transition-all mt-4">
                    Enregistrer la sous-zone
                </button>
            </form>
        </main>
    </div>

    <x-slot name="scripts">
        @vite(['resources/js/form-handler.js'])
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const mapRoute = "{{ route('sous-zones.map', $zone->id) }}";
                setupMapRedirect('btnMap', mapRoute, 'sous-zone');
                if(document.getElementById('btnMapEdit')) {
                    setupMapRedirect('btnMapEdit', mapRoute, 'sous-zone');
                }
            });
        </script>
    </x-slot>
</x-app-layout>