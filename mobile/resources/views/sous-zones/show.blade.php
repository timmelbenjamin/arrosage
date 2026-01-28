<x-app-layout>
    <div class="fixed inset-0 mx-auto w-full max-w-[450px] h-[100dvh] bg-white flex flex-col overflow-hidden">

        <div class="relative h-72 bg-slate-900 overflow-hidden">
                 
                <div class="w-full h-full flex items-center justify-center bg-slate-800">
                    <i class="fa-solid fa-layer-group text-slate-600 text-5xl"></i>
                </div>

            <a href="{{ route('zones.show', $sousZone->id_zone) }}" class="absolute top-6 left-6 w-12 h-12 bg-white/20 backdrop-blur-md border border-white/30 rounded-2xl flex items-center justify-center text-white active:scale-90 transition-all z-20">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
        </div>

        <div class="flex-grow -mt-12 bg-slate-50 rounded-t-[3rem] p-8 shadow-2xl relative z-10 overflow-y-auto">

            <div class="mb-8">
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2 py-1 bg-blue-100 text-blue-600 text-[9px] font-black uppercase rounded-md tracking-widest">{{ $sousZone->type_espace }}</span>
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Secteur : {{ $sousZone->zone->nom }}</span>
                </div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">{{ $sousZone->nom }}</h1>
            </div>

            @if($sousZone->image)
                <div class="w-full bg-slate-200/50 rounded-[2rem] overflow-hidden mb-8 border-4 border-white shadow-lg h-48">
                <img src="{{ asset('storage/' . $sousZone->image) }}"
                    class="w-full h-full object-cover"
                    alt="Vue de {{ $sousZone->nom }}">
            </div> 
            @endif

            <div class="grid grid-cols-2 gap-4 mb-8">
                <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100">
                    <i class="fa-solid fa-maximize text-blue-600 text-lg mb-2"></i>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Surface</p>
                    <p class="text-xl font-black text-slate-800">{{ $sousZone->surface_m2 }} m²</p>
                </div>
                <div class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100">
                    <i class="fa-solid fa-droplet text-blue-600 text-lg mb-2"></i>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Seuil</p>
                    <p class="text-xl font-black text-slate-800">{{ $sousZone->seuil_bas }}% - {{ $sousZone->seuil_haut }}%</p>
                </div>
            </div>

            <div class="mb-8">
                <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-4 italic">Périmètre GPS</h2>
                <div id="detailsMap" class="w-full h-40 rounded-[2rem] shadow-inner bg-slate-200 border-4 border-white overflow-hidden relative z-0"></div>
            </div>

            <div class="flex gap-3 pb-10">
                <a href="{{ route('sous-zones.edit', $sousZone->id) }}" class="flex-grow bg-slate-900 text-white font-bold py-4 rounded-2xl flex items-center justify-center gap-2 shadow-lg shadow-slate-200 active:scale-95 transition-all">
                    <i class="fa-solid fa-pen-to-square"></i> MODIFIER
                </a>

                <form action="{{ route('sous-zones.destroy', $sousZone->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ?')" class="contents">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-16 bg-white border border-red-100 text-red-500 rounded-2xl flex items-center justify-center active:bg-red-50 transition-all">
                        <i class="fa-solid fa-trash-can text-lg"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <x-slot name="scripts">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


        <script>
            window.mapContext = {
                type: 'polygon',
                data: @json($sousZone->position)
            };
        </script>

        @vite(['resources/js/map-details.js'])
    </x-slot>
</x-app-layout>