<x-app-layout>
    <div class="relative mx-auto w-full max-w-[450px] h-screen bg-slate-50 flex flex-col">


        <header class="bg-white p-6 pb-4 shadow-sm z-20">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-black text-slate-800 tracking-tight">Zones</h1>

                <a href="{{ route('zones.create') }}" class="bg-blue-600 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-lg shadow-blue-200 active:scale-95 transition-all">
                    <i class="fa-solid fa-plus mr-1"></i> CRÉER UNE ZONE
                </a>
            </div>
        </header>

        <main class="flex-grow overflow-y-auto p-4 space-y-6 pb-28">

            @forelse($zones as $zone)
            <div class="bg-white rounded-[2.5rem] p-6 shadow-sm border border-slate-100 flex flex-col gap-5">

                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl overflow-hidden bg-slate-100 flex items-center justify-center">
                            @if($zone->image)
                            <img src="{{ asset('storage/' . $zone->image) }}"
                                alt="Image {{ $zone->nom }}"
                                class="w-full h-full object-cover">
                            @else
                            <i class="fa-solid fa-map-location-dot text-blue-600 text-xl"></i>
                            @endif
                        </div>

                        <div>
                            <h3 class="font-black text-slate-800 text-lg leading-tight">{{ $zone->nom }}</h3>
                        </div>
                    </div>
                </div>

                <div class="h-px bg-slate-100 w-full"></div>

                <div class="flex flex-col gap-3">
                    <a href="{{ route('sous-zones.create', $zone->id) }}"
                        class="flex items-center justify-between px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl group active:bg-blue-600 transition-colors">

                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center text-slate-400 group-active:text-blue-600 transition-colors">
                                <i class="fa-solid fa-plus text-xs"></i>
                            </div>
                            <span class="text-[11px] font-bold text-slate-500 group-active:text-white uppercase tracking-widest">
                                Ajouter une sous-zone
                            </span>
                        </div>

                        <i class="fa-solid fa-chevron-right text-[10px] text-slate-300 group-active:text-white"></i>
                    </a>

                    <div class="flex gap-2 w-full">
                        <a href="{{ route('zones.show', $zone->id) }}"
                            class="flex-grow bg-white border border-slate-200 text-slate-600 text-[11px] font-bold py-3 rounded-2xl uppercase tracking-widest text-center active:bg-slate-50 transition-colors">
                            Voir les détails
                        </a>

                        <form action="{{ route('zones.destroy', $zone->id) }}" method="POST" onsubmit="return confirm('Supprimer cette zone ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-14 h-full bg-white border border-slate-200 text-slate-300 rounded-2xl active:text-red-500 active:bg-red-50 active:border-red-100 transition-all hover:text-red-500">
                                <i class="fa-solid fa-trash-can text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-20">
                <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-map-pin text-slate-300 text-2xl"></i>
                </div>
                <p class="text-slate-400 font-bold">Aucune zone enregistrée</p>
            </div>
            @endforelse

        </main>

        <nav class="absolute bottom-6 left-4 right-4 z-[1000]">
            <div class="flex justify-around items-center p-3 rounded-[2rem] shadow-2xl border border-white/50 bg-white/85 backdrop-blur-md">
                <a href="{{ url('/') }}" class="flex flex-col items-center gap-1 active:scale-90 transition-transform group text-slate-400">
                    <div class="w-12 h-8 flex items-center justify-center rounded-2xl group-hover:bg-slate-100 transition-colors">
                        <i class="fa-solid fa-tree text-lg"></i>
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-widest">Carte</span>
                </a>

                <a href="{{route('capteurs.index')}}" class="flex flex-col items-center gap-1 active:scale-90 transition-transform group text-slate-400">
                    <div class="w-12 h-8 flex items-center justify-center rounded-2xl group-hover:bg-slate-100 transition-colors">
                        <i class="fa-solid fa-microchip text-lg"></i>
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-widest">Capteurs</span>
                </a>

                <a href="{{ route('stations.index') }}" class="flex flex-col items-center gap-1 active:scale-90 transition-transform group text-slate-400">
                    <div class="w-12 h-8 flex items-center justify-center rounded-2xl group-hover:bg-slate-100 transition-colors">
                        <i class="fa-solid fa-shower text-lg"></i>
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-widest">Stations</span>
                </a>
            </div>
        </nav>
    </div>
</x-app-layout>
