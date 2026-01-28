<x-app-layout>
    <div class="fixed inset-0 mx-auto w-full max-w-[450px] h-[100dvh] overflow-hidden bg-slate-200 shadow-2xl flex flex-col overscroll-none">
        
        <div id="mapSelector" class="absolute inset-0 z-0"></div>

        <div class="absolute top-4 left-4 right-4 z-[1000] pointer-events-none">
            <div class="bg-white/90 backdrop-blur-md p-4 rounded-2xl shadow-xl border border-white/50 text-center pointer-events-auto">
                <p class="text-sm font-bold text-slate-700">
                    <i class="fa-solid fa-hand-pointer text-blue-600 mr-2 animate-bounce"></i>
                    Cliquez pour dessiner la zone
                </p>
            </div>
        </div>

        <div class="absolute bottom-8 left-4 right-4 z-[1000] flex gap-3">
            @php
                $cancelRoute = $zoneId ? route('zones.edit', $zoneId) : route('zones.create');
            @endphp
            
            <a href="{{ $cancelRoute }}?name={{ urlencode($name) }}" class="bg-white text-slate-600 w-12 h-14 flex items-center justify-center rounded-2xl shadow-lg active:scale-90 transition-transform">
                <i class="fa-solid fa-xmark text-xl"></i>
            </a>

            <button id="btnConfirm" disabled class="flex-grow h-14 bg-slate-400 text-white font-black uppercase tracking-widest rounded-2xl shadow-lg flex items-center justify-center gap-2 active:scale-95 transition-all disabled:opacity-50">
                <i class="fa-solid fa-check"></i>
                Valider
            </button>

            <button onclick="resetMap()" class="bg-white text-red-500 w-12 h-14 flex items-center justify-center rounded-2xl shadow-lg active:scale-90 active:bg-red-50 transition-all">
                <i class="fa-solid fa-trash-can"></i>
            </button>
        </div>
    </div>

    <x-slot name="scripts">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            window.mapSelectorContext = {
                type: 'zone',
                data: {
                    name: "{{ $name }}",
                    zoneId: "{{ $zoneId }}",
                    baseUrl: "{{ url('zones') }}",
                    createUrl: "{{ route('zones.create') }}"
                }
            };

            if (typeof window.resetMap !== 'function') {
                window.resetMap = function() {
                    if (window.currentLayer) {
                        window.map.removeLayer(window.currentLayer);
                        window.currentLayer = null;
                        document.getElementById('btnConfirm').disabled = true;
                        document.getElementById('btnConfirm').classList.replace('bg-blue-600', 'bg-slate-400');
                    }
                };
            }
        </script>
        @vite(['resources/js/map-selector.js'])
    </x-slot>
</x-app-layout>