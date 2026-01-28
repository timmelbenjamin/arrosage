<x-app-layout>
    <div class="fixed inset-0 mx-auto w-full max-w-[450px] h-[100dvh] bg-slate-50 flex flex-col overflow-hidden overscroll-none">

        <header class="flex-none p-6 pb-2 bg-slate-50 z-20">
            <div class="flex items-center gap-4 mb-2">
                <a href="{{ route('sous-zones.show', $sousZone->id) }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl text-slate-400 shadow-sm border border-slate-100 active:scale-95 transition-transform">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2 text-[9px] font-black text-slate-400 uppercase tracking-widest">
                        <i class="fa-solid fa-layer-group text-blue-500"></i>
                        <span>Dans : {{ $sousZone->zone?->nom }}</span>
                    </div>
                    <h1 class="text-xl font-black text-slate-800 tracking-tight">Modifier Sous-Zone</h1>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 scrollbar-hide">
            <form action="{{ route('sous-zones.update', $sousZone->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 pb-12">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase text-slate-400 pl-1">Nom</label>
                        <input type="text" id="nomInput" name="nom" 
                            value="{{ old('nom', $sousZone->nom) }}" required
                            class="w-full rounded-2xl border-none shadow-sm bg-white p-4 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase text-slate-400 pl-1">Type d'espace</label>
                        <div class="relative">
                            <select name="type_espace" id="typeInput" required
                                class="w-full rounded-2xl border-none shadow-sm bg-white p-4 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 appearance-none cursor-pointer">
                                <option value="PELOUSE" {{ (old('type_espace', $sousZone->type_espace) == 'PELOUSE') ? 'selected' : '' }}>🌱 Pelouse</option>
                                <option value="FLORAL" {{ (old('type_espace', $sousZone->type_espace) == 'FLORAL') ? 'selected' : '' }}>🌸 Massif</option>
                                <option value="ARBRE" {{ (old('type_espace', $sousZone->type_espace) == 'ARBRE') ? 'selected' : '' }}>🌳 Arbre</option>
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
                        value="{{ old('surface_m2', $sousZone->surface_m2) }}" required
                        class="w-full rounded-2xl border-none shadow-sm bg-white p-4 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-slate-400 pl-1">Localisation (GPS)</label>
                    <input type="hidden" name="position" value="{{ is_array($sousZone->position) ? json_encode($sousZone->position) : $sousZone->position }}">

                    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-500 text-white rounded-xl flex items-center justify-center shadow-sm">
                                <i class="fa-solid fa-route"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-blue-800">Tracé GPS</p>
                                <p class="text-[10px] text-blue-400 uppercase font-black">Enregistré</p>
                            </div>
                        </div>
                        <a href="#" id="btnMap" class="text-xs font-bold text-blue-600 underline">Redessiner</a>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-slate-400 pl-1">Photo</label>
                    <label class="relative border-2 border-dashed border-slate-300 rounded-3xl p-6 flex flex-col items-center justify-center gap-2 text-slate-400 bg-white/50 active:bg-white active:border-blue-500 cursor-pointer transition-all overflow-hidden min-h-[120px]">
                        @if($sousZone->image)
                            <img src="{{ asset('storage/'.$sousZone->image) }}" id="currentImage" class="absolute inset-0 w-full h-full object-cover opacity-20 z-0">
                        @endif
                        <div class="relative z-10 flex flex-col items-center">
                            <i class="fa-solid fa-camera text-2xl mb-1"></i>
                            <span class="text-[10px] font-bold uppercase text-center" id="fileNameLabel">Remplacer la photo</span>
                        </div>
                        <input type="file" name="image" id="imageInput" class="hidden" accept="image/*">
                    </label>
                </div>

                <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-[2rem] p-6 text-white shadow-xl shadow-blue-200">
                    <div class="flex items-center gap-2 mb-6 opacity-80">
                        <i class="fa-solid fa-droplet"></i>
                        <h4 class="font-bold text-xs uppercase tracking-widest">Objectifs Humidité</h4>
                    </div>
                    <div class="flex items-center justify-between gap-8">
                        <div class="text-center">
                            <input type="number" id="seuilBasInput" name="seuil_bas" value="{{ old('seuil_bas', $sousZone->seuil_bas) }}"
                                class="bg-transparent border-none text-3xl font-black w-20 text-center focus:ring-0 p-0 placeholder-white/50">
                            <p class="text-[9px] uppercase font-bold opacity-60 mt-1">Min %</p>
                        </div>
                        <div class="h-10 w-px bg-white/20"></div>
                        <div class="text-center">
                            <input type="number" id="seuilHautInput" name="seuil_haut" value="{{ old('seuil_haut', $sousZone->seuil_haut) }}"
                                class="bg-transparent border-none text-3xl font-black w-20 text-center focus:ring-0 p-0 placeholder-white/50">
                            <p class="text-[9px] uppercase font-bold opacity-60 mt-1">Max %</p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-slate-900 text-white font-black uppercase tracking-widest py-4 rounded-2xl shadow-lg active:scale-95 transition-all mt-4 mb-6">
                    Mettre à jour
                </button>
            </form>
        </main>
    </div>
    <x-slot name="scripts">
        @vite(['resources/js/form-handler.js'])
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                setupMapRedirect(
                    'btnMap', 
                    "{{ route('sous-zones.map', $sousZone->id_zone) }}?id={{ $sousZone->id }}&edit_mode=true", 
                    'sous-zone'
                );

                const input = document.getElementById('imageInput');
                const label = document.getElementById('fileNameLabel');
                const currentImg = document.getElementById('currentImage');

                input.addEventListener('change', () => {
                    if (input.files.length) {
                        label.textContent = "Sélectionné : " + input.files[0].name;
                        if (currentImg) currentImg.style.opacity = "0.05";
                    }
                });
            });
        </script>
    </x-slot>
</x-app-layout>