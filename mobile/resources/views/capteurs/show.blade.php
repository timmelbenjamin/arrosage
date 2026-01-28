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

            <div class="grid grid-cols-2 gap-4 mb-8">
                <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col items-center justify-center gap-2">
                    <i class="fa-solid fa-battery-three-quarters text-emerald-500 text-2xl"></i>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Batterie</p>
                    <p class="text-xl font-black text-slate-800">{{ round($capteur->bat, 1) }}<span class="text-xs ml-0.5">V</span></p>
                </div>
                <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col items-center justify-center gap-2">
                    <i class="fa-solid fa-temperature-half text-orange-500 text-2xl"></i>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Température</p>
                    <p class="text-xl font-black text-slate-800">{{ round($capteur->temp, 1) }}°C</p>
                </div>
                <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col items-center justify-center gap-2">
                    <i class="fa-solid fa-droplet text-blue-500 text-2xl"></i>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Humidité</p>
                    <p class="text-xl font-black text-slate-800">{{ round($capteur->hum) }}%</p>
                </div>
                <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 flex flex-col items-center justify-center gap-2">
                    <i class="fa-solid fa-bolt text-amber-500 text-2xl"></i>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Conductivité</p>
                    <p class="text-xl font-black text-slate-800">{{ round($capteur->conduct) }} <span class="text-[10px] font-bold text-slate-400">µS</span></p>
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
        </div>
    </div>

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