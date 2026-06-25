<x-app-layout>

    <div class="relative mx-auto w-full max-w-[450px] h-screen bg-slate-50 flex flex-col p-6">

        <div class="mb-10">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Connexion<span class="text-blue-600">.</span></h1>
            <p class="text-slate-500 text-sm">Heureux de vous revoir, technicien.</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="email" required class="w-full bg-white border-none rounded-2xl py-4 pl-12 pr-4 shadow-sm focus:ring-2 focus:ring-blue-500 transition-all shadow-blue-100/50">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Mot de passe</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" required class="w-full bg-white border-none rounded-2xl py-4 pl-12 pr-4 shadow-sm focus:ring-2 focus:ring-blue-500 transition-all shadow-blue-100/50">
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-200 active:scale-[0.98] transition-all mt-6">
                Se connecter
            </button>
        </form>

        <div class="mt-auto text-center pb-6">
            <p class="text-slate-500 text-sm">Pas encore de compte ?
                <a href="{{ route('register') }}" class="text-blue-600 font-bold underline decoration-blue-200 underline-offset-4">S'inscrire</a>
            </p>
        </div>
        <div class="mt-auto text-center pb-6">
            <a href="https://sae501-arrosage.trebes.etu.mmi-unistra.fr/desktop/public/admin/login" class="text-blue-600 font-bold underline decoration-blue-200 underline-offset-4">Accéder à la version desktop</a>
            </p>
        </div>
    </div>
</x-app-layout>
