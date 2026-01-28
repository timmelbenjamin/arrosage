<x-app-layout>
<div class="fixed inset-0 mx-auto w-full max-w-[450px] h-[100dvh] bg-slate-50 flex flex-col overflow-hidden overscroll-none">
        <div id="map" class="absolute inset-0 z-0"></div>

        <div class="absolute top-4 left-4 right-4 z-[1000]">
            <div class="bg-white/90 backdrop-blur-md p-4 rounded-2xl shadow-xl border border-white/50 text-center">
                <p class="text-sm font-bold text-slate-700">Placer la station</p>
                <p class="text-[10px] text-emerald-600 uppercase font-bold">Zone : {{ $sousZone->nom }}</p>
            </div>
        </div>

        <div class="absolute bottom-8 left-4 right-4 z-[1000] flex gap-3">
            <button onclick="goBack()" class="bg-white text-slate-600 w-12 h-14 flex items-center justify-center rounded-2xl shadow-lg">
                <i class="fa-solid fa-arrow-left"></i>
            </button>

            <button id="btnConfirm" disabled class="flex-grow h-14 bg-slate-400 text-white font-bold rounded-2xl shadow-lg transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-check"></i> Confirmer la position
            </button>
        </div>
    </div>

    <x-slot name="scripts">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            window.mapSelectorContext = {
                type: 'station',
                data: {
                    subZoneId: "{{ $sousZone->id }}",
                    subZonePosition: @json($sousZone->position),
                    baseUrl: "{{ url('stations') }}",
                    createUrl: "{{ route('stations.create') }}"
                }
            };
        </script>
        @vite(['resources/js/map-selector.js'])
    </x-slot>
</x-app-layout>