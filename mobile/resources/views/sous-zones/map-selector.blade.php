<x-app-layout>
    <div class="relative mx-auto w-full max-w-[450px] h-screen overflow-hidden bg-slate-200">
        <div id="mapSelector" class="absolute inset-0 z-0"></div>

        <div class="absolute top-4 left-4 right-4 z-[1000]">
            <div class="bg-white/90 backdrop-blur-md p-4 rounded-2xl shadow-xl border border-white/50 text-center">
                <p class="text-sm font-bold text-slate-700">Tracer la sous-zone</p>
                <div class="flex items-center justify-center gap-2 mt-2">
                    <span class="w-3 h-3 rounded-full border border-slate-400 border-dashed"></span>
                    <span class="text-[10px] text-slate-500 uppercase font-bold">Zone Parente</span>
                    <span class="w-3 h-3 rounded-full bg-emerald-500 ml-2"></span>
                    <span class="text-[10px] text-slate-500 uppercase font-bold">Nouvelle</span>
                </div>
            </div>
        </div>

        <div class="absolute bottom-8 left-4 right-4 z-[1000] flex gap-3">
            <button onclick="goBack()" class="bg-white text-slate-600 w-12 h-14 flex items-center justify-center rounded-2xl shadow-lg">
                <i class="fa-solid fa-arrow-left"></i>
            </button>

            <button id="btnConfirm" disabled class="flex-grow h-14 bg-slate-400 text-white font-bold rounded-2xl shadow-lg transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-check"></i> Valider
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
                type: 'subzone',
                data: {
                    inputs: @json($inputs),
                    parentZone: @json($zone->position),
                    existingSubZones: @json($existingSubZones),
                    color: '#' + Math.floor(Math.random() * 16777215).toString(16),
                    baseUrl: "{{ url('sous-zones') }}",
                    createUrl: "{{ route('sous-zones.create', $zone->id) }}"
                }
            };
        </script>
        @vite(['resources/js/map-selector.js'])
    </x-slot>
</x-app-layout>