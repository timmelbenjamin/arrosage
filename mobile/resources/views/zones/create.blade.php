<x-app-layout>

    <div class="relative mx-auto w-full max-w-[450px] h-screen bg-slate-50 flex flex-col p-6 overflow-y-auto">

        <div class="mb-8 flex items-center gap-4">
            <a href="{{ route('zones.index') }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl text-slate-400 shadow-sm border border-slate-100 active:scale-95 transition-transform">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Nouvelle Zone</h1>
        </div>

        <form action="{{ route('zones.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Nom de la zone</label>
                <input type="text" id="nameInput" name="name" value="{{ old('name', $name) }}" required
                    class="w-full bg-white border-none rounded-2xl py-4 px-6 shadow-sm focus:ring-2 focus:ring-blue-500 transition-all placeholder:text-slate-300" placeholder="Ex: Champs Nord">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">
                    Photo du site
                </label>

                <label id="dropzone"
                    class="border-2 border-dashed border-slate-300 rounded-3xl p-8 flex flex-col items-center justify-center gap-2 text-slate-400 bg-slate-100/50
        hover:bg-white hover:border-blue-400 hover:text-blue-500 transition-all cursor-pointer">

                    <i class="fa-solid fa-cloud-arrow-up text-3xl mb-2"></i>
                    <span class="text-xs font-bold uppercase text-center">
                        Cliquer ou glisser une image ici
                    </span>

                    <span id="fileName" class="text-[10px] mt-2 hidden"></span>

                    <input type="file" name="image" id="imageInput" accept="image/*" class="hidden">
                </label>
            </div>


            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Localisation</label>

                <input type="hidden" name="position" value="{{ old('position', $position) }}">

                @if($position)
                <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-emerald-800">Zone délimitée</p>
                            <p class="text-[10px] text-emerald-600">Coordonnées enregistrées</p>
                        </div>
                    </div>
                    <a href="#" id="btnMapEdit" class="text-xs font-bold text-emerald-600 underline">Modifier</a>
                </div>
                @else
                <a href="#" id="btnMap" class="flex items-center justify-between p-4 bg-white border border-slate-200 rounded-2xl shadow-sm hover:border-blue-500 group transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                        <span class="text-sm font-bold text-slate-600 group-hover:text-blue-600 transition-colors">Définir sur la carte</span>
                    </div>
                    <i class="fa-solid fa-chevron-right text-slate-300"></i>
                </a>
                @endif
            </div>

            <button type="submit" class="w-full bg-slate-800 text-white font-bold py-4 rounded-2xl shadow-xl shadow-slate-200 active:scale-95 transition-all mt-8 disabled:opacity-50 disabled:cursor-not-allowed">
                Créer la zone
            </button>
        </form>
    </div>

    <script>
        function updateMapLink(linkId) {
            const link = document.getElementById(linkId);
            if (link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const nameVal = document.getElementById('nameInput').value;
                    const positionVal = document.querySelector('input[name="position"]').value;
                    // On construit l'URL avec les paramètres
                    let url = "{{ route('zones.select-position') }}?name=" + encodeURIComponent(nameVal);
                    if (positionVal) url += "&position=" + encodeURIComponent(positionVal);

                    window.location.href = url;
                });
            }
        }
        updateMapLink('btnMap');
        updateMapLink('btnMapEdit');
        const dropzone = document.getElementById('dropzone');
        const input = document.getElementById('imageInput');
        const fileName = document.getElementById('fileName');

        // clic
        dropzone.addEventListener('click', () => input.click());

        // affichage du nom
        input.addEventListener('change', () => {
            if (input.files.length) {
                fileName.textContent = input.files[0].name;
                fileName.classList.remove('hidden');
            }
        });

        // drag
        dropzone.addEventListener('dragover', e => {
            e.preventDefault();
            dropzone.classList.add('border-blue-500', 'bg-white');
        });

        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('border-blue-500', 'bg-white');
        });

        dropzone.addEventListener('drop', e => {
            e.preventDefault();
            dropzone.classList.remove('border-blue-500', 'bg-white');

            if (e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                fileName.textContent = e.dataTransfer.files[0].name;
                fileName.classList.remove('hidden');
            }
        });
    </script>
</x-app-layout>
