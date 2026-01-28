<x-app-layout>
    <div class="relative mx-auto w-full max-w-[450px] h-screen bg-slate-50 flex flex-col p-6 overflow-y-auto">

        <div class="mb-8 flex items-center gap-4">
            <a href="{{ route('stations.index') }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl text-slate-400 shadow-sm border border-slate-100 active:scale-95 transition-transform">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Nouvelle Station</h1>
        </div>

        <form action="{{ route('stations.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Nom de la station</label>
                <input type="text" id="nameInput" name="nom" value="{{ request('nom') }}" required
                    class="w-full bg-white border-none rounded-2xl py-4 px-6 shadow-sm focus:ring-2 focus:ring-emerald-500 transition-all placeholder:text-slate-300" placeholder="Ex: Capteur Potager">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Sous-Zone associée</label>
                <select id="sousZoneSelect" name="sous-zone_id" required
                    class="w-full bg-white border-none rounded-2xl py-4 px-6 shadow-sm focus:ring-2 focus:ring-emerald-500 transition-all appearance-none">
                    <option value="">Choisir une sous-zone...</option>
                    @foreach($sousZones as $sz)
                        <option value="{{ $sz->id }}" {{ request('sous_zone_id') == $sz->id ? 'selected' : '' }}>
                            {{ $sz->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Type de diffusion</label>
                <select id="typeSelect" name="type" required
                    class="w-full bg-white border-none rounded-2xl py-4 px-6 shadow-sm focus:ring-2 focus:ring-emerald-500 transition-all appearance-none">
                    <option value="goutte à goutte" {{ request('type') == 'goutte à goutte' ? 'selected' : '' }}>Goutte à goutte</option>
                    <option value="à flot" {{ request('type') == 'à flot' ? 'selected' : '' }}>Libre (À flot)</option>
                </select>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Position GPS</label>

                <input type="hidden" name="lat" value="{{ request('lat') }}">
                <input type="hidden" name="long" value="{{ request('long') }}">

                @if(request('lat') && request('long'))
                    <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-emerald-800">Position définie</p>
                                <p class="text-[10px] text-emerald-600">{{ round(request('lat'), 5) }}, {{ round(request('long'), 5) }}</p>
                            </div>
                        </div>
                        <a href="#" id="btnMap" class="text-xs font-bold text-emerald-600 underline">Modifier</a>
                    </div>
                @else
                    <a href="#" id="btnMap" class="flex items-center justify-between p-4 bg-white border border-slate-200 rounded-2xl shadow-sm hover:border-emerald-500 group transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                <i class="fa-solid fa-crosshairs"></i>
                            </div>
                            <span class="text-sm font-bold text-slate-600 group-hover:text-emerald-600 transition-colors">Placer sur la carte</span>
                        </div>
                        <i class="fa-solid fa-chevron-right text-slate-300"></i>
                    </a>
                @endif
            </div>

            <button type="submit" class="w-full bg-emerald-600 text-white font-bold py-4 rounded-2xl shadow-xl shadow-emerald-100 active:scale-95 transition-all mt-8">
                Créer la station
            </button>
        </form>
    </div>

    <script>
        document.getElementById('btnMap').addEventListener('click', function(e) {
            e.preventDefault();
            const szId = document.getElementById('sousZoneSelect').value;
            if (!szId) {
                alert('Veuillez sélectionner une sous-zone d\'abord.');
                return;
            }

            const name = document.getElementById('nameInput').value;
            const type = document.getElementById('typeSelect').value;

            // On construit l'URL pour le MapSelector des stations
            let url = "{{ url('stations/select-position') }}/" + szId;
            url += "?nom=" + encodeURIComponent(name) + "&type=" + encodeURIComponent(type);

            window.location.href = url;
        });
    </script>
</x-app-layout>
