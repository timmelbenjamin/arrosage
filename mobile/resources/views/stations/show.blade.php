<x-app-layout>
    <div class="relative mx-auto w-full max-w-[450px] h-screen bg-slate-50 flex flex-col">

        <div class="relative h-48 bg-emerald-600 overflow-hidden">
            <div class="absolute inset-0 z-0"></div>
            
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent z-10 pointer-events-none"></div>

            <a href="{{ route('stations.index') }}" class="absolute top-6 left-6 w-10 h-10 flex items-center justify-center bg-white/20 backdrop-blur-md rounded-xl text-white active:scale-95 transition-all z-20">
                <i class="fa-solid fa-arrow-left"></i>
            </a>

            <div class="absolute bottom-6 left-6 right-6 z-10 pointer-events-none">
                <span class="text-[10px] font-bold text-emerald-200 uppercase tracking-widest block mb-1">Station d'arrosage</span>
                <h1 class="text-3xl font-black text-white tracking-tight">{{ $station->nom }}</h1>
            </div>
        </div>

        <main class="flex-grow overflow-y-auto p-6 space-y-6 pb-28 -mt-4 relative z-20 bg-slate-50 rounded-t-[2rem]">

            <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-layer-group text-xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sous-Zone liée</p>
                        <h3 class="font-bold text-slate-800">{{ $station->sousZone->nom ?? 'Non associée' }}</h3>
                    </div>
                </div>
                @if($station->sousZone)
                <a href="{{ route('sous-zones.show', $station->sousZone->id) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors"> 
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-droplet text-xs"></i>
                    </div>
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Débit</p>
                    <p class="text-xl font-black text-slate-800">{{ $station->debit }} <span class="text-xs font-normal text-slate-400">L/h</span></p>
                </div>

                <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-percent text-xs"></i>
                    </div>
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Uniformité</p>
                    <p class="text-xl font-black text-slate-800">{{ $station->uniformite }}<span class="text-xs font-normal text-slate-400">%</span></p>
                </div>

                <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-vial text-xs"></i>
                    </div>
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">RU Max</p>
                    <p class="text-xl font-black text-slate-800">{{ $station->RU_mm }} <span class="text-xs font-normal text-slate-400">mm</span></p>
                </div>

                <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-gears text-xs"></i>
                    </div>
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Type</p>
                    <p class="text-[13px] font-black text-slate-800 uppercase tracking-tighter mt-1 truncate">{{ $station->type }}</p>
                </div>
            </div>

<div id="miniMap" class="w-full h-48 rounded-[2.5rem] shadow-lg shadow-slate-200 bg-slate-200 border-4 border-white overflow-hidden relative z-0"></div>

            <a href="{{ route('stations.edit', $station->id) }}" class="flex items-center justify-center gap-3 w-full bg-white border-2 border-slate-200 text-slate-800 py-4 rounded-2xl font-black uppercase tracking-widest active:bg-slate-100 transition-all">
                <i class="fa-solid fa-pen-to-square text-emerald-600"></i>
                Modifier la station
            </a>
        </main>
    </div>

    <x-slot name="scripts">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            window.mapContext = {
                type: 'station', // Type hybride
                data: {
                    station: {
                        lat: {{ $station->lat ?? 'null' }},
                        lng: {{ $station->long ?? 'null' }}
                    },
                    // On passe aussi le polygone de la sous-zone parente
                    zone: @json($station->sousZone ? $station->sousZone->position : [])
                }
            };
        </script>

        @vite(['resources/js/map-details.js'])
    </x-slot>
</x-app-layout>