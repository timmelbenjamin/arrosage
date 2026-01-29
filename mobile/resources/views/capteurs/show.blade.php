<x-app-layout>
    <div class="fixed inset-0 mx-auto w-full max-w-[450px] h-[100dvh] bg-white flex flex-col overflow-hidden overscroll-none">

        <header class="flex-none relative h-72 bg-slate-900 overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover grayscale">
            </div>
            
            <div class="w-full h-full flex flex-col items-center justify-center relative z-10 pb-8">
                <div class="w-24 h-24 bg-white/10 backdrop-blur-md rounded-full flex items-center justify-center border-2 border-white/20 mb-4 shadow-xl">
                    <i class="fa-solid fa-microchip text-white text-4xl"></i>
                </div>
                <div class="px-3 py-1 bg-emerald-500/20 backdrop-blur border border-emerald-400/50 rounded-full">
                    <span class="text-emerald-300 text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Connecté
                    </span>
                </div>
            </div>

            <a href="{{ route('capteurs.index') }}" class="absolute top-6 left-6 w-12 h-12 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl flex items-center justify-center text-white active:scale-90 transition-all z-20">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
        </header>

        <main class="flex-1 overflow-y-auto -mt-12 bg-slate-50 rounded-t-[3rem] p-8 shadow-2xl relative z-10 scrollbar-hide">

            <div class="mb-8 text-center px-4">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Identifiant Appareil</span>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight mt-1 break-words">
                    {{ $capteur->deviceName }}
                </h1>
                @if($capteur->sousZone)
                <a href="{{ route('sous-zones.show', $capteur->sousZone->id) }}" class="inline-flex items-center gap-2 mt-3 text-[10px] font-black text-blue-600 bg-blue-50 px-4 py-2 rounded-xl uppercase tracking-wider">
                    <i class="fa-solid fa-layer-group"></i> {{ $capteur->sousZone->nom }}
                </a>
                @endif
            </div>

            @if($capteur->sousZone)
                <div class="mb-8" x-data="{ editing: {{ $capteur->stations->isEmpty() ? 'true' : 'false' }} }">
                    <div class="flex justify-between items-end mb-4 px-2">
                        <h2 class="text-xs font-black text-slate-800 uppercase tracking-widest">Pilotage Stations</h2>
                        <button x-show="!editing && {{ $capteur->stations->count() }} > 0" 
                                @click="editing = true" 
                                class="text-[10px] font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-3 py-1 rounded-lg hover:bg-blue-100 transition-colors">
                            <i class="fa-solid fa-pen-to-square mr-1"></i> Modifier
                        </button>
                    </div>

                    <div x-show="!editing && {{ $capteur->stations->count() }} > 0" class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                <i class="fa-solid fa-faucet-drip"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Configuration active</p>
                                <p class="text-xs text-slate-400">{{ $capteur->stations->count() }} station(s) pilotée(s)</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($capteur->stations as $station)
                                <span class="text-[10px] font-bold text-slate-600 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100">
                                    {{ $station->nom }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <form x-show="editing" action="{{ route('capteurs.associer', $capteur->id) }}" method="POST" 
                          class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                        @csrf
                        <div class="mb-4">
                            <p class="text-[11px] text-slate-400 leading-tight">Cochez les stations de la zone <strong>{{ $capteur->sousZone->nom }}</strong> à associer.</p>
                        </div>

                        @if(count($stationsDisponibles) > 0)
                            <div class="space-y-2 mb-4 max-h-40 overflow-y-auto pr-1 scrollbar-hide">
                                @foreach($stationsDisponibles as $st)
                                    <label class="flex items-center justify-between p-3 rounded-xl border border-slate-100 hover:bg-slate-50 transition-all cursor-pointer">
                                        <span class="text-xs font-bold text-slate-700">{{ $st->nom }}</span>
                                        <input type="checkbox" name="stations[]" value="{{ $st->id }}" 
                                            class="rounded text-emerald-500 focus:ring-emerald-500"
                                            {{ $st->id_capteur == $capteur->id ? 'checked' : '' }}>
                                    </label>
                                @endforeach
                            </div>
                            <div class="flex gap-2">
                                <button x-show="{{ $capteur->stations->count() }} > 0" @click.prevent="editing = false" type="button" class="flex-1 py-3 rounded-xl text-[10px] font-bold text-slate-500 bg-slate-100">Annuler</button>
                                <button type="submit" class="flex-1 bg-slate-900 text-white py-3 rounded-xl text-[10px] font-black uppercase tracking-widest">Valider</button>
                            </div>
                        @else
                            <p class="text-[10px] text-slate-400 text-center italic">Aucune station dans cette zone.</p>
                        @endif
                    </form>
                </div>
            @endif

            <div class="grid grid-cols-2 gap-4 mb-8">
                <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col items-center justify-center gap-2 text-center">
                    <i class="fa-solid fa-battery-three-quarters text-emerald-500 text-xl"></i>
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Batterie</p>
                    <p class="text-lg font-black text-slate-800">{{ round($capteur->bat, 1) }}V</p>
                </div>
                <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col items-center justify-center gap-2 text-center">
                    <i class="fa-solid fa-temperature-half text-orange-500 text-xl"></i>
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Température</p>
                    <p class="text-lg font-black text-slate-800">{{ round($capteur->temp, 1) }}°C</p>
                </div>
                <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col items-center justify-center gap-2 text-center">
                    <i class="fa-solid fa-droplet text-blue-500 text-xl"></i>
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Humidité</p>
                    <p class="text-lg font-black text-slate-800">{{ round($capteur->hum) }}%</p>
                </div>
                <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col items-center justify-center gap-2 text-center">
                    <i class="fa-solid fa-bolt text-amber-500 text-xl"></i>
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Conductivité</p>
                    <p class="text-lg font-black text-slate-800">{{ round($capteur->conduct) }}</p>
                </div>
            </div>

            <div class="mb-12">
                <div class="flex justify-between items-end mb-4 px-2">
                    <h2 class="text-xs font-black text-slate-800 uppercase tracking-widest">Localisation</h2>
                    <span class="text-[9px] text-slate-400 font-mono bg-white px-2 py-1 rounded border border-slate-100">
                        {{ round($capteur->latitude, 4) }}, {{ round($capteur->longitude, 4) }}
                    </span>
                </div>
                <div id="detailsMap" class="w-full h-48 rounded-[2.5rem] shadow-lg shadow-slate-200 bg-slate-200 border-4 border-white overflow-hidden relative z-0"></div>
            </div>
        </main>
    </div>

    <script src="//unpkg.com/alpinejs" defer></script>
    <x-slot name="scripts">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            window.mapContext = {
                type: 'point',
                data: {
                    lat: {{ $capteur->latitude ?? 'null' }},
                    lng: {{ $capteur->longitude ?? 'null' }}
                }
            };
        </script>
        @vite(['resources/js/map-details.js'])
    </x-slot>
</x-app-layout>