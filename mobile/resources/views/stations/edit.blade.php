<x-app-layout>
    <div class="fixed inset-0 mx-auto w-full max-w-[450px] h-[100dvh] bg-slate-50 flex flex-col overflow-hidden overscroll-none">

        <header class="flex-none p-6 pb-2 bg-slate-50 z-20">
            <div class="flex items-center gap-4">
                <a href="{{ route('stations.show', $station->id) }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl text-slate-400 shadow-sm border border-slate-100 active:scale-95 transition-transform">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight">Modifier Station</h1>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 scrollbar-hide">
            <form action="{{ route('stations.update', $station->id) }}" method="POST" class="space-y-6 pb-10">
                @csrf
                @method('PUT')

                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Nom de la station</label>
                    <input type="text" id="nameInput" name="nom" value="{{ old('nom', request('nom', $station->nom)) }}" required
                        class="w-full bg-white border-none rounded-2xl py-4 px-6 shadow-sm focus:ring-2 focus:ring-emerald-500 transition-all">
                </div>

                <div class="space-y-2">
    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Sous-Zone associée</label>
    <div class="relative">
        <select id="sousZoneSelect" name="sous_zones_id" required
            class="w-full bg-white border-none rounded-2xl py-4 px-6 shadow-sm focus:ring-2 focus:ring-emerald-500 transition-all appearance-none cursor-pointer">
            
            <option value="">Choisir une sous-zone...</option>

            @foreach($zones as $zone)
                <optgroup label="📍 {{ strtoupper($zone->nom) }} —————">
                    @foreach($zone->sousZones as $sz)
                        <option value="{{ $sz->id }}" 
                            {{ old('sous_zones_id', request('sous_zones_id', $station->sous_zones_id)) == $sz->id ? 'selected' : '' }}>
                            {{ $sz->nom }}
                        </option>
                    @endforeach
                </optgroup>
            @endforeach

        </select>
        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-300">
            <i class="fa-solid fa-chevron-down text-xs"></i>
        </div>
    </div>
</div>

                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Type de diffusion</label>
                    <div class="relative">
                        <select id="typeSelect" name="type" required
                            class="w-full bg-white border-none rounded-2xl py-4 px-6 shadow-sm focus:ring-2 focus:ring-emerald-500 transition-all appearance-none cursor-pointer">
                            <option value="goutte à goutte" {{ old('type', request('type', $station->type)) == 'goutte à goutte' ? 'selected' : '' }}>Goutte à goutte</option>
                            <option value="à flot" {{ old('type', request('type', $station->type)) == 'à flot' ? 'selected' : '' }}>Libre (À flot)</option>
                        </select>
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-300">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Position GPS</label>

                    <input type="hidden" name="lat" value="{{ request('lat', $station->lat) }}">
                    <input type="hidden" name="long" value="{{ request('long', $station->long) }}">

                    <a href="#" id="btnMap" class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 flex items-center justify-between group active:bg-emerald-100 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center shadow-sm">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-emerald-800">Position actuelle</p>
                                <p class="text-[10px] text-emerald-600 font-mono">
                                    {{ round(request('lat', $station->lat), 5) }}, {{ round(request('long', $station->long), 5) }}
                                </p>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-emerald-600 underline">Changer</span>
                    </a>
                </div>

                <button type="submit" class="w-full bg-slate-800 text-white font-black uppercase tracking-widest py-4 rounded-2xl shadow-xl shadow-slate-200 active:scale-95 transition-all mt-4 mb-6">
                    Mettre à jour
                </button>
            </form>
        </main>
    </div>


    <script>
        document.getElementById('btnMap').addEventListener('click', function(e) {
            e.preventDefault();
            const szId = document.getElementById('sousZoneSelect').value;
            const name = document.getElementById('nameInput').value;
            const type = document.getElementById('typeSelect').value;

            let url = "{{ url('stations/select-position') }}/" + szId;
            url += "?nom=" + encodeURIComponent(name) + "&type=" + encodeURIComponent(type) + "&edit_id={{ $station->id }}";

            window.location.href = url;
        });
    </script>
</x-app-layout>