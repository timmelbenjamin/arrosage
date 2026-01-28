<x-app-layout>
    <div class="fixed inset-0 mx-auto w-full max-w-[450px] h-[100dvh] bg-slate-50 flex flex-col overflow-hidden overscroll-none">
        
        <header class="flex-none relative h-48 w-full bg-slate-200 z-0">
            <div class="w-full h-full flex items-center justify-center bg-blue-600">
                <i class="fa-solid fa-map-location-dot text-white text-6xl"></i>
            </div>

            <a href="{{ route('zones.index') }}" class="absolute top-6 left-6 w-10 h-10 bg-white/90 backdrop-blur-md rounded-xl flex items-center justify-center text-slate-800 shadow-lg active:scale-95 transition-transform z-20">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
        </header>

        <main class="flex-1 overflow-y-auto -mt-8 bg-slate-50 rounded-t-[2.5rem] p-8 shadow-2xl relative z-10 pb-12 scrollbar-hide">
            
            <div class="mb-8">
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-[0.2em]">Détails Techniques</span>
                <h1 class="text-3xl font-black text-slate-800 mt-1">{{ $zone->nom }}</h1>
            </div>

            @if($zone->image)
            <div class="w-full bg-slate-200/50 rounded-[2rem] overflow-hidden mb-8 border-4 border-white shadow-lg h-48 flex-shrink-0">
                <img src="{{ asset('storage/' . $zone->image) }}"
                    class="w-full h-full object-cover"
                    alt="Vue de {{ $zone->nom }}">
            </div>
            @endif

            <div class="mt-8">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-black text-slate-800 italic">Sous-zones</h2>
                    <span class="bg-blue-100 text-blue-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">
                        {{ $zone->sousZones->count() }} @choice('secteur|secteurs', $zone->sousZones->count())
                    </span>
                </div>

                <div class="grid gap-4">
                    @forelse($zone->sousZones as $subZone)
                    <div class="group relative bg-white border border-slate-100 rounded-[2rem] p-4 shadow-sm active:scale-[0.98] transition-all">
                        <a href="{{ route('sous-zones.show', $subZone->id) }}" class="block">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-2xl overflow-hidden bg-slate-100 flex-shrink-0 shadow-inner relative">
                                    @if($subZone->image)
                                    <img src="{{ asset('storage/' . $subZone->image) }}" class="w-full h-full object-cover">
                                    @else
                                    <div class="w-full h-full flex items-center justify-center bg-slate-50 text-slate-300">
                                        <i class="fa-solid fa-seedling text-xl"></i>
                                    </div>
                                    @endif
                                </div>

                                <div class="flex-grow min-w-0">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-black text-slate-800 tracking-tight truncate">{{ $subZone->nom }}</h3>
                                        <span class="text-[9px] px-2 py-0.5 bg-slate-100 text-slate-500 rounded-md font-bold uppercase flex-shrink-0">{{ $subZone->type_espace }}</span>
                                    </div>

                                    <div class="flex items-center gap-3 mt-1">
                                        <div class="flex items-center gap-1 text-blue-600">
                                            <i class="fa-solid fa-droplet text-[10px]"></i>
                                            <span class="text-xs font-black">{{ round($subZone->seuil_bas) }}% - {{ round($subZone->seuil_haut) }}%</span>
                                        </div>
                                        <div class="text-slate-400 text-[10px] font-bold">
                                            <i class="fa-solid fa-maximize mr-1"></i>{{ round($subZone->surface_m2) }} m²
                                        </div>
                                    </div>
                                </div>

                                <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-200 group-active:text-blue-500 transition-colors">
                                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                    @empty
                    <div class="border-2 border-dashed border-slate-200 rounded-3xl p-8 flex flex-col items-center justify-center text-slate-300 italic text-sm text-center">
                        <i class="fa-solid fa-layer-group text-3xl mb-3 opacity-20"></i>
                        <p>Aucune sous-zone configurée.</p>
                        <a href="{{ route('sous-zones.create', $zone->id) }}" class="mt-4 text-blue-600 text-xs font-bold not-italic uppercase tracking-widest">
                            + Ajouter la première
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>

            <a href="{{ route('zones.edit', $zone->id) }}" class="flex items-center justify-center gap-3 w-full bg-white border-2 border-slate-200 text-slate-800 py-4 rounded-2xl font-black uppercase tracking-widest active:bg-slate-100 active:scale-[0.98] transition-all mt-8 mb-4">
                <i class="fa-solid fa-pen-to-square text-emerald-600"></i>
                Modifier la zone
            </a>
        </main>
    </div>
</x-app-layout>