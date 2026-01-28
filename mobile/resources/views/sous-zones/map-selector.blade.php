<x-app-layout>
    <div class="fixed inset-0 mx-auto w-full max-w-[450px] h-[100dvh] overflow-hidden bg-slate-200 shadow-2xl flex flex-col overscroll-none">
        
        <div id="mapSelector" class="absolute inset-0 z-0"></div>

        <div class="absolute top-4 left-4 right-4 z-[1000] pointer-events-none">
            <div class="bg-white/90 backdrop-blur-md p-4 rounded-2xl shadow-xl border border-white/50 text-center pointer-events-auto">
                <p class="text-sm font-black text-slate-700 tracking-tight">Tracer la sous-zone</p>
                <div class="flex items-center justify-center gap-4 mt-2">
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-md border-2 border-slate-400 border-dashed"></span>
                        <span class="text-[9px] text-slate-500 uppercase font-black tracking-widest">Parente</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-md bg-emerald-500 shadow-sm shadow-emerald-200"></span>
                        <span class="text-[9px] text-slate-500 uppercase font-black tracking-widest">Nouvelle</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-8 left-4 right-4 z-[1000] flex gap-3">
            <button onclick="goBack()" class="bg-white text-slate-600 w-12 h-14 flex items-center justify-center rounded-2xl shadow-lg active:scale-90 transition-transform">
                <i class="fa-solid fa-arrow-left text-lg"></i>
            </button>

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

            window.goBack = function() {
                const url = new URL(window.mapSelectorContext.data.createUrl);
                const inputs = window.mapSelectorContext.data.inputs;
                Object.keys(inputs).forEach(key => {
                    if(inputs[key]) url.searchParams.append(key, inputs[key]);
                });
                window.location.href = url.toString();
            };
        </script>
        @vite(['resources/js/map-selector.js'])
    </x-slot>
</x-app-layout>