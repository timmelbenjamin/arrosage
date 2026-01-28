<x-app-layout>
    <div class="relative mx-auto w-full max-w-[450px] h-screen bg-slate-50 flex flex-col p-6 overflow-y-auto">

        <!-- Header identique au create -->
        <div class="mb-6">
            <div class="flex items-center gap-3 text-slate-400 text-xs font-bold uppercase tracking-widest mb-2">
                <i class="fa-solid fa-layer-group"></i>
                <span>Dans : {{ $sousZone->zone?->nom }}</span>
            </div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Modifier la Sous-Zone</h1>
        </div>

        <form action="{{ route('sous-zones.update', $sousZone->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 pb-20">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-slate-400">Nom</label>
                    <input type="text" id="nomInput" name="nom" value="{{ old('nom', $sousZone->nom) }}" required
                        class="w-full rounded-2xl border-none shadow-sm bg-white p-4 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase text-slate-400">Type</label>
                    <input type="text" id="typeInput" name="type_espace" value="{{ old('type_espace', $sousZone->type_espace) }}"
                        class="w-full rounded-2xl border-none shadow-sm bg-white p-4 font-bold text-slate-700">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase text-slate-400">Surface (m²)</label>
                <input type="number" id="surfaceInput" name="surface_m2" value="{{ old('surface_m2', $sousZone->surface_m2) }}" required
                    class="w-full rounded-2xl border-none shadow-sm bg-white p-4 font-bold text-slate-700">
            </div>


            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Localisation (GPS)</label>
                <input type="hidden" name="position" value="{{ is_array($sousZone->position) ? json_encode($sousZone->position) : $sousZone->position }}">

                <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-500 text-white rounded-xl flex items-center justify-center"><i class="fa-solid fa-route"></i></div>
                        <div>
                            <p class="text-sm font-bold text-blue-800">Tracé GPS</p>
                        </div>
                    </div>
                    <a href="#" id="btnMap" class="text-xs font-bold text-blue-600 underline">Redessiner</a>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase text-slate-400">Photo</label>
                <label class="relative border-2 border-dashed border-slate-300 rounded-3xl p-6 flex flex-col items-center justify-center gap-2 text-slate-400 bg-white/50 hover:bg-white hover:border-blue-500 cursor-pointer transition-all">
                    @if($sousZone->image)
                        <img src="{{ asset('storage/'.$sousZone->image) }}" class="absolute inset-0 w-full h-full object-cover opacity-10 rounded-3xl">
                    @endif
                    <i class="fa-solid fa-camera text-2xl mb-1"></i>
                    <span class="text-[10px] font-bold uppercase text-center" id="fileName">Remplacer la photo</span>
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
                        <input type="number" id="seuilBasInput" name="seuil_bas" value="{{ old('seuil_bas', $sousZone->seuil_bas) }}"
                            class="bg-transparent border-none text-3xl font-black w-20 text-center focus:ring-0 p-0 placeholder-white/50">
                        <p class="text-[9px] uppercase font-bold opacity-60 mt-1">Seuil Bas %</p>
                    </div>
                    <div class="h-10 w-px bg-white/20"></div>
                    <div class="text-center">
                        <input type="number" id="seuilHautInput" name="seuil_haut" value="{{ old('seuil_haut', $sousZone->seuil_haut) }}"
                            class="bg-transparent border-none text-3xl font-black w-20 text-center focus:ring-0 p-0 placeholder-white/50">
                        <p class="text-[9px] uppercase font-bold opacity-60 mt-1">Seuil Haut %</p>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-slate-900 text-white font-bold py-4 rounded-2xl shadow-lg active:scale-95 transition-all">
                Mettre à jour la sous-zone
            </button>
        </form>
    </div>

    <script>
        const imgInput = document.getElementById('imageInput');
        imgInput.addEventListener('change', () => {
            if(imgInput.files.length) document.getElementById('fileName').innerText = imgInput.files[0].name;
        });

        document.getElementById('btnMap').addEventListener('click', function(e) {
            e.preventDefault();
            const params = new URLSearchParams({
                id: "{{ $sousZone->id }}", // Crucial pour le retour vers Edit
                nom: document.getElementById('nomInput').value,
                type_espace: document.getElementById('typeInput').value,
                surface: document.getElementById('surfaceInput').value,
                seuil_bas: document.getElementById('seuilBasInput').value,
                seuil_haut: document.getElementById('seuilHautInput').value,
                edit_mode: true
            });
            window.location.href = "{{ route('sous-zones.map', $sousZone->id_zone) }}?" + params.toString();
        });
    </script>
</x-app-layout>
