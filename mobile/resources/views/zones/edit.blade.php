<x-app-layout>
    <div class="relative mx-auto w-full max-w-[450px] h-screen bg-slate-50 flex flex-col p-6 overflow-y-auto">
        <div class="mb-8 flex items-center gap-4">
            <a href="{{ route('zones.show', $zone) }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl text-slate-400 shadow-sm border border-slate-100 active:scale-95 transition-transform">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Modifier la Zone</h1>
        </div>

        <form action="{{ route('zones.update', $zone) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Nom de la zone</label>
                <input type="text" id="nameInput" name="name" value="{{ old('name', $name) }}" required
                    class="w-full bg-white border-none rounded-2xl py-4 px-6 shadow-sm focus:ring-2 focus:ring-blue-500 transition-all">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Photo du site</label>
                <label id="dropzone" class="relative border-2 border-dashed border-slate-300 rounded-3xl p-6 flex flex-col items-center justify-center gap-2 text-slate-400 bg-slate-100/50 hover:bg-white transition-all cursor-pointer overflow-hidden min-h-[150px]">
                    @if($zone->image)
                    <div id="currentImage" class="absolute inset-0">
                        <img src="{{ asset('storage/' . $zone->image) }}" class="w-full h-full object-cover opacity-40">
                    </div>
                    @endif
                    <div class="relative z-10 flex flex-col items-center">
                        <i class="fa-solid fa-camera text-2xl mb-2"></i>
                        <span class="text-[10px] font-bold uppercase text-center">Cliquer pour remplacer la photo</span>
                        <span id="fileName" class="text-[10px] mt-2 text-blue-600 font-bold hidden"></span>
                    </div>
                    <input type="file" name="image" id="imageInput" accept="image/*" class="hidden">
                </label>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Localisation (GPS)</label>
                <input type="hidden" name="position" value="{{ request('position', json_encode($zone->position)) }}">

                <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-600 text-white rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-route"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-blue-800">Tracé GPS</p>
                        </div>
                    </div>
                    <a href="#" id="btnMapEdit" class="text-xs font-bold text-blue-600 underline">Redessiner</a>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-2xl shadow-xl shadow-blue-100 active:scale-95 transition-all mt-8">
                Mettre à jour
            </button>
        </form>
    </div>

    <script>
        document.getElementById('btnMapEdit').addEventListener('click', function(e) {
            e.preventDefault();
            const nameVal = document.getElementById('nameInput').value;
            // On passe l'ID de la zone pour que le MapSelector sache où revenir
            let url = "{{ route('zones.select-position') }}?name=" + encodeURIComponent(nameVal) + "&zone_id={{ $zone->id }}";
            window.location.href = url;
        });

        // Preview nom de fichier
        const input = document.getElementById('imageInput');
        const fileName = document.getElementById('fileName');
        const currentImg = document.getElementById('currentImage');

        input.addEventListener('change', () => {
            if (input.files.length) {
                fileName.textContent = "Sélectionné : " + input.files[0].name;
                fileName.classList.remove('hidden');
                if (currentImg) currentImg.style.opacity = "0.1";
            }
        });
    </script>
</x-app-layout>
