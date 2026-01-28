<x-app-layout>
    <div class="relative mx-auto w-full max-w-[450px] h-screen overflow-hidden bg-white shadow-[0_0_50px_rgba(0,0,0,0.1)] flex flex-col">

        <header class="absolute top-4 left-0 right-0 z-[1000] px-4 text-center">
            @auth
            <a href="{{ route('profil') }}" class="inline-flex w-11 h-11 items-center justify-center bg-blue-600 text-white rounded-xl shadow-lg active:scale-95 transition-transform">
                <i class="fa-solid fa-user-gear"></i>
            </a>
            @endauth
        </header>

        <div id="map" class="absolute inset-0 z-0"></div>

        <button id="btn-locate" class="absolute right-4 bottom-28 z-[1000] w-12 h-12 flex items-center justify-center rounded-full shadow-lg border border-white/30 bg-white/85 backdrop-blur-md text-slate-700 active:bg-emerald-500 active:text-white transition-colors">
            <i class="fa-solid fa-location-crosshairs text-xl"></i>
        </button>

        <nav class="absolute bottom-6 left-4 right-4 z-[1000]">
            <div class="flex justify-around items-center p-3 rounded-[2rem] shadow-2xl border border-white/50 bg-white/85 backdrop-blur-md">
                <a href="{{ route('zones.index') }}" class="flex flex-col items-center gap-1 group text-slate-400">
                    <i class="fa-solid fa-tree text-lg"></i>
                    <span class="text-[11px] font-bold uppercase">Zones</span>
                </a>
                <a href="{{route('capteurs.index')}}" class="flex flex-col items-center gap-1 group text-slate-400">
                    <i class="fa-solid fa-microchip text-lg"></i>
                    <span class="text-[11px] font-bold uppercase tracking-widest">Capteurs</span>
                </a>
                <a href="{{ route('stations.index') }}" class="flex flex-col items-center gap-1 group text-slate-400">
                    <i class="fa-solid fa-shower text-lg"></i>
                    <span class="text-[11px] font-bold uppercase">Stations</span>
                </a>
            </div>
        </nav>
    </div>

    <x-slot name="scripts">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        
        <script src="https://arrosage.allegre.ens.mmi-unistra.fr/socket.io/socket.io.js"></script>

        <script>
            window.mapData = {
                zones: @json($zones),
                capteurs: @json($capteurs)
            };
        </script>

        @vite(['resources/js/map-dashboard.js'])
    </x-slot>
</x-app-layout>