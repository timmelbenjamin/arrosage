<x-app-layout>
    <div class="relative mx-auto w-full max-w-[450px] h-screen overflow-hidden bg-slate-200 shadow-[0_0_50px_rgba(0,0,0,0.1)]">
        <div id="mapSelector" class="absolute inset-0 z-0"></div>

        <div class="absolute top-4 left-4 right-4 z-[1000]">
            <div class="bg-white/90 backdrop-blur-md p-4 rounded-2xl shadow-xl border border-white/50 text-center">
                <p class="text-sm font-bold text-slate-700">
                    <i class="fa-solid fa-hand-pointer text-blue-600 mr-2"></i>
                    Dessiner la zone
                </p>
            </div>
        </div>

        <div class="absolute bottom-8 left-4 right-4 z-[1000] flex gap-3">
            @php
            $cancelRoute = $zoneId ? route('zones.edit', $zoneId) : route('zones.create');
            @endphp
            <a href="{{ $cancelRoute }}?name={{ urlencode($name) }}" class="bg-white text-slate-600 w-12 h-14 flex items-center justify-center rounded-2xl shadow-lg">
                <i class="fa-solid fa-xmark text-xl"></i>
            </a>

            <button id="btnConfirm" disabled class="flex-grow h-14 bg-slate-400 text-white font-bold rounded-2xl shadow-lg flex items-center justify-center gap-2">
                <i class="fa-solid fa-check"></i>
                Valider
            </button>

            <button onclick="resetMap()" class="bg-white text-red-500 w-12 h-14 flex items-center justify-center rounded-2xl shadow-lg">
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
        </script>
        @vite(['resources/js/map-selector.js'])
    </x-slot>
</x-app-layout>