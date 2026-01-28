<x-app-layout>
    <div class="relative mx-auto w-full max-w-[450px] h-screen bg-slate-50 flex flex-col">

        <div class="bg-blue-600 p-8 pt-12 rounded-b-[3rem] shadow-lg text-center">
            <div class="w-24 h-24 bg-white rounded-full mx-auto mb-4 flex items-center justify-center shadow-inner">
                <i class="fa-solid fa-user-gear text-4xl text-blue-600"></i>
            </div>
            <h1 class="text-white text-2xl font-black italic uppercase tracking-tighter">
                {{ Auth::user()->username }}
            </h1>
            <p class="text-blue-100 text-sm">{{ Auth::user()->email }}</p>
        </div>

        <div class="flex-grow p-6 -mt-8">
            <div class="bg-white rounded-3xl shadow-xl p-6 space-y-6">

                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Informations Techniques</h3>
                    <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-2xl">
                        <i class="fa-solid fa-id-badge text-blue-600"></i>
                        <span class="text-slate-700 font-medium">Nom du Technicien : {{ Auth::user()->name }}</span>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-3 bg-red-50 text-red-600 font-bold py-4 rounded-2xl border border-red-100 active:scale-95 transition-all">
                        <i class="fa-solid fa-power-off"></i>
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>

        <nav class="p-6">
            <a href="{{ route('accueil') }}" class="flex items-center justify-center gap-2 text-slate-400 font-bold uppercase text-xs tracking-widest">
                <i class="fa-solid fa-arrow-left"></i>
                Retour à la carte
            </a>
        </nav>
    </div>
</x-app-layout>
