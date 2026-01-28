<x-app-layout>
    <div class="relative mx-auto w-full max-w-[450px] h-screen bg-slate-50 flex flex-col p-6 overflow-y-auto">

        <div class="mb-6">
            <div class="flex items-center gap-3 text-slate-400 text-xs font-bold uppercase tracking-widest mb-2">
                <i class="fa-solid fa-layer-group"></i>
                <span>Dans : {{ $zone->nom }}</span>
            </div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Nouvelle Sous-Zone</h1>
        </div>

        <form action="{{ route('sous-zones.store', $zone->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 pb-20">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-slate-400">Nom</label>
                    <input type="text" id="nomInput" name="nom" value="{{ $nom }}" placeholder="Ex: Massif Roses" required
                        class="w-full rounded-2xl border-none shadow-sm bg-white p-4 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-slate-400">Type</label>
                    <input type="text" name="type_espace" id="typeInput" class="w-full rounded-2xl border-none shadow-sm bg-white p-4 font-bold text-slate-700">
                    </input>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase text-slate-400">Surface (m²)</label>
                <input type="number" id="surfaceInput" name="surface_m2" value="{{ $surface }}" placeholder="Ex: 50" required
                    class="w-full rounded-2xl border-none shadow-sm bg-white p-4 font-bold text-slate-700">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase text-slate-400">Emplacement</label>
                <input type="hidden" name="position" value="{{ $position }}">

                @if($position)
                    <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center"><i class="fa-solid fa-check"></i></div>
                            <div>
                                <p class="text-sm font-bold text-emerald-800">Zone définie</p>
                                <p class="text-[10px] text-emerald-600">Coordonnées enregistrées</p>
                            </div>
                        </div>
                        <a href="#" id="btnMap" class="text-xs font-bold text-emerald-600 underline">Modifier</a>
                    </div>
                @else
                    <a href="#" id="btnMap" class="flex items-center justify-between p-5 bg-white rounded-3xl shadow-sm border border-slate-100 hover:border-blue-500 group transition-all">
                        <span class="font-bold text-slate-700 group-hover:text-blue-600">Délimiter sur la carte</span>
                        <i class="fa-solid fa-map-location-dot text-blue-200 group-hover:text-blue-600 text-xl"></i>
                    </a>
                @endif
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase text-slate-400">Photo</label>
                <label class="relative border-2 border-dashed border-slate-300 rounded-3xl p-6 flex flex-col items-center justify-center gap-2 text-slate-400 bg-white/50 hover:bg-white hover:border-blue-500 cursor-pointer transition-all">
                    <i class="fa-solid fa-camera text-2xl mb-1"></i>
                    <span class="text-[10px] font-bold uppercase text-center" id="fileName">Ajouter une photo</span>
                    <input type="file" name="image" id="imageInput" class="hidden" accept="image/*">
                </label>
            </div>

            <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-[2rem] p-6 text-white shadow-xl shadow-blue-200">
                <div class="flex items-center gap-2 mb-6 opacity-80">
                    <i class="fa-solid fa-droplet"></i>
                    <h4 class="font-bold text-xs uppercase tracking-widest">Hydrométrie Cible</h4>
                </div>
                <div class="flex items-center justify-between gap-8">
                    <div class="text-center">
                        <input type="number" id="seuilBasInput" name="seuil_bas" value="{{ $seuil_bas ?? 20 }}" class="bg-transparent border-none text-3xl font-black w-20 text-center focus:ring-0 p-0 placeholder-white/50">
                        <p class="text-[9px] uppercase font-bold opacity-60 mt-1">Seuil Bas %</p>
                    </div>
                    <div class="h-10 w-px bg-white/20"></div>
                    <div class="text-center">
                        <input type="number" id="seuilHautInput" name="seuil_haut" value="{{ $seuil_haut ?? 80 }}" class="bg-transparent border-none text-3xl font-black w-20 text-center focus:ring-0 p-0 placeholder-white/50">
                        <p class="text-[9px] uppercase font-bold opacity-60 mt-1">Seuil Haut %</p>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-slate-900 text-white font-bold py-4 rounded-2xl shadow-lg active:scale-95 transition-all">
                Enregistrer la sous-zone
            </button>
        </form>
    </div>

    <script>
        // Gestion Image
        const imgInput = document.getElementById('imageInput');
        imgInput.addEventListener('change', () => {
            if(imgInput.files.length) document.getElementById('fileName').innerText = imgInput.files[0].name;
        });

        // Redirection vers la Map avec conservation des données
        document.getElementById('btnMap').addEventListener('click', function(e) {
            e.preventDefault();
            // On récupère toutes les valeurs actuelles pour ne pas les perdre
            const params = new URLSearchParams({
                nom: document.getElementById('nomInput').value,
                type_espace: document.getElementById('typeInput').value,
                surface: document.getElementById('surfaceInput').value,
                seuil_bas: document.getElementById('seuilBasInput').value,
                seuil_haut: document.getElementById('seuilHautInput').value,
            });
            window.location.href = "{{ route('sous-zones.map', $zone->id) }}?" + params.toString();
        });
    </script>
</x-app-layout>
