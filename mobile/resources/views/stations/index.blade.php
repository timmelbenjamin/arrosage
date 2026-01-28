<x-app-layout>
    <div class="relative mx-auto w-full max-w-[450px] h-screen bg-slate-50 flex flex-col">

        <header class="bg-white p-6 pb-4 shadow-sm z-20">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-black text-slate-800 tracking-tight">Stations</h1>

                <a href="{{ route('stations.create') }}" class="bg-emerald-600 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-lg shadow-emerald-200 active:scale-95 transition-all">
                    <i class="fa-solid fa-plus mr-1"></i> CRÉER UNE STATION
                </a>
            </div>

            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </span>
                <input type="text" placeholder="Rechercher une station..."
                    class="w-full bg-slate-100 border-none rounded-2xl py-3 pl-11 pr-4 text-sm focus:ring-2 focus:ring-emerald-500 transition-all">
            </div>
        </header>

        <main class="flex-grow overflow-y-auto p-4 space-y-6 pb-28">

            @forelse($stations as $station)
            <div class="bg-white rounded-[2.5rem] p-6 shadow-sm border border-slate-100 flex flex-col gap-5">

                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                            @if($station->type == 'goutte à goutte')
                                <i class="fa-solid fa-faucet-drip text-xl"></i>
                            @else
                                <i class="fa-solid fa-shower text-xl"></i>
                            @endif
                        </div>

                        <div>
                            <h3 class="font-black text-slate-800 text-lg leading-tight">{{ $station->nom }}</h3>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                {{ $station->type }}
                            </span>
                        </div>
                    </div>

                    @if($station->sousZone)
                    <div class="bg-slate-100 px-3 py-1 rounded-full">
                         <span class="text-[9px] font-black text-slate-500 uppercase">{{ $station->sousZone->nom }}</span>
                    </div>
                    @endif
                </div>

                <div class="flex gap-2 w-full">
                    <a href="{{ route('stations.show', $station->id) }}"
                        class="flex-grow bg-white border border-slate-200 text-slate-600 text-[11px] font-bold py-3 rounded-2xl uppercase tracking-widest text-center active:bg-slate-50 transition-colors">
                        Détails & GPS
                    </a>

                    <form action="{{ route('stations.destroy', $station->id) }}" method="POST" onsubmit="return confirm('Supprimer cette station ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-14 h-full bg-white border border-slate-200 text-slate-300 rounded-2xl active:text-red-500 active:bg-red-50 active:border-red-100 transition-all hover:text-red-500">
                            <i class="fa-solid fa-trash-can text-sm"></i>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center py-20">
                <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-microchip text-emerald-200 text-2xl"></i>
                </div>
                <p class="text-slate-400 font-bold">Aucune station enregistrée</p>
                <p class="text-slate-300 text-xs mt-1 px-10">Ajoutez votre première station</p>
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

                <a href="{{ route('zones.index') }}" class="flex flex-col items-center gap-1 active:scale-90 transition-transform group text-slate-400">
                    <div class="w-12 h-8 flex items-center justify-center rounded-2xl group-hover:bg-slate-100 transition-colors">
                        <i class="fa-solid fa-tree text-lg"></i>
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-widest">Zones</span>
                </a>
            </div>
        </nav>
    </div>
</x-app-layout>
