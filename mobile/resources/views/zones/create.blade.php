<x-app-layout>
    <div class="fixed inset-0 mx-auto w-full max-w-[450px] h-[100dvh] bg-slate-50 flex flex-col overflow-hidden overscroll-none">

        <header class="flex-none p-6 pb-2 bg-slate-50 z-20">
            <div class="flex items-center gap-4">
                <a href="{{ route('zones.index') }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl text-slate-400 shadow-sm border border-slate-100 active:scale-95 transition-transform">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight">Nouvelle Zone</h1>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 scrollbar-hide">
            <form action="{{ route('zones.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 pb-12">
                @csrf

                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Nom de la zone</label>
                    <input type="text" id="nameInput" name="name" value="{{ old('name', $name ?? '') }}" required
                        class="w-full bg-white border-none rounded-2xl py-4 px-6 shadow-sm focus:ring-2 focus:ring-blue-500 transition-all placeholder:text-slate-300" placeholder="Ex: Champs Nord">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Localisation</label>
                    <input type="hidden" name="position" value="{{ old('position', $position ?? '') }}">

                    @if(isset($position) && $position)
                        <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-emerald-800">Zone délimitée</p>
                                    <p class="text-[10px] text-emerald-600 uppercase font-bold">Prêt à l'enregistrement</p>
                                </div>
                            </div>
                            <a href="#" id="btnMapEdit" class="text-xs font-bold text-emerald-600 underline">Modifier</a>
                        </div>
                    @else
                        <a href="#" id="btnMap" class="flex items-center justify-between p-4 bg-white border border-slate-200 rounded-2xl shadow-sm hover:border-blue-500 group active:bg-blue-50 transition-all">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center group-active:bg-blue-600 group-active:text-white transition-colors shadow-sm">
                                    <i class="fa-solid fa-map-location-dot"></i>
                                </div>
                                <span class="text-sm font-bold text-slate-600 group-active:text-blue-600 transition-colors">Définir sur la carte</span>
                            </div>
                            <i class="fa-solid fa-chevron-right text-slate-300 group-active:text-blue-600"></i>
                        </a>
                    @endif
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Photo du site</label>
                    <label class="relative border-2 border-dashed border-slate-300 rounded-3xl p-8 flex flex-col items-center justify-center gap-2 text-slate-400 bg-white/50 active:bg-white active:border-blue-500 cursor-pointer transition-all">
                        <i class="fa-solid fa-camera text-3xl mb-1"></i>
                        <span class="text-[10px] font-bold uppercase text-center" id="fileName">Ajouter une photo</span>
                        <input type="file" name="image" id="imageInput" class="hidden" accept="image/*">
                    </label>
                </div>

                <button type="submit" class="w-full bg-slate-800 text-white font-black uppercase tracking-widest py-4 rounded-2xl shadow-xl shadow-slate-200 active:scale-95 transition-all mt-6 disabled:opacity-50">
                    Créer la zone
                </button>
            </form>
        </main>
    </div>

    <x-slot name="scripts">
        @vite(['resources/js/form-handler.js'])
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const mapOptions = {
                    route: "{{ route('zones.select-position') }}",
                    type: 'zone'
                };

                setupMapRedirect('btnMap', mapOptions.route, mapOptions.type);
                
                if (document.getElementById('btnMapEdit')) {
                    setupMapRedirect('btnMapEdit', mapOptions.route, mapOptions.type);
                }

                document.getElementById('imageInput').addEventListener('change', function(e) {
                    const fileName = e.target.files[0] ? e.target.files[0].name : "Ajouter une photo";
                    document.getElementById('fileName').textContent = fileName;
                });
            });
        </script>
    </x-slot>
</x-app-layout>