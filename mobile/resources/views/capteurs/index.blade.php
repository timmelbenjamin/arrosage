<x-app-layout>
    <div class="relative mx-auto w-full max-w-[450px] h-screen bg-slate-50 flex flex-col overflow-x-hidden">

        <div class="relative h-64 w-full bg-slate-800">
            <div class="w-full h-full flex items-center justify-center">
                <i class="fa-solid fa-wifi text-slate-700 text-8xl opacity-30"></i>
            </div>

            <a href="{{ route('accueil') }}" class="absolute top-6 left-6 w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center text-white shadow-lg active:scale-90 transition-transform">
                <i class="fa-solid fa-arrow-left"></i>
            </a>

            <div class="absolute bottom-12 left-8 right-8 text-center">
                <h1 class="text-3xl font-black text-white tracking-tight">Mes Capteurs</h1>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mt-1">
                    {{ $capteurs->count() }} appareils
                </p>
            </div>
        </div>

        <div class="flex-grow -mt-8 bg-slate-50 rounded-t-[2.5rem] p-8 shadow-2xl relative z-10 overflow-y-auto">

            <div class="grid gap-4 pb-20">
                @forelse($capteurs as $capteur)
                <div class="group relative bg-white border border-slate-100 rounded-[2rem] p-4 shadow-sm hover:shadow-md transition-all overflow-hidden">
                    <a href="{{ route('capteurs.show', $capteur->id) }}" class="block">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-microchip text-2xl"></i>
                            </div>

                            <div class="flex-1 min-w-0">
                                <h3 class="font-black text-slate-800 text-lg truncate">
                                    {{ $capteur->deviceName }}
                                </h3>
                            </div>

                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-300 flex-shrink-0 group-hover:text-blue-500 transition-colors">
                                <i class="fa-solid fa-chevron-right text-xs"></i>
                            </div>
                        </div>
                    </a>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center py-10 text-slate-400 opacity-60">
                    <i class="fa-solid fa-box-open text-4xl mb-3"></i>
                    <p class="text-sm font-bold">Aucun capteur trouvé</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
