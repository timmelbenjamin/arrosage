<x-app-layout>

    <div class="relative mx-auto w-full max-w-[450px] h-screen bg-slate-50 flex flex-col p-6 overflow-y-auto">

        <div class="mb-8">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Créer un compte<span class="text-blue-600">.</span></h1>
            <p class="text-slate-500 text-sm">Rejoignez le réseau d'irrigation.</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Votre Nom</label>
                <input type="text" name="name" required class="w-full bg-white border-none rounded-2xl py-4 px-6 shadow-sm focus:ring-2 focus:ring-blue-500 transition-all shadow-blue-100/50">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Email professionnel</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full bg-white border-none rounded-2xl py-4 px-6 shadow-sm focus:ring-2 @error('email') ring-2 ring-red-500 @else focus:ring-blue-500 @enderror transition-all shadow-blue-100/50">

                @error('email')
                <p class="text-red-500 text-[11px] font-bold pl-2 mt-1">
                    <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}
                </p>
                @enderror
    </div>

    <div class="space-y-2 mt-4">
        <label class="text-xs font-bold uppercase tracking-wider text-slate-400 pl-1">Mot de passe</label>
        <input type="password" name="password" required
            class="w-full bg-white border-none rounded-2xl py-4 px-6 shadow-sm focus:ring-2 @error('password') ring-2 ring-red-500 @else focus:ring-blue-500 @enderror transition-all shadow-blue-100/50">

        @error('password')
        <p class="text-red-500 text-[11px] font-bold pl-2 mt-1">
            <i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}
        </p>
        @enderror
    </div>

    <button type="submit" class="w-full bg-slate-800 text-white font-bold py-4 rounded-2xl shadow-lg active:scale-[0.98] transition-all mt-4">
        Créer mon compte
    </button>
    </form>

    <div class="mt-8 text-center pb-6">
        <a href="{{ route('login') }}" class="text-slate-400 text-sm font-medium hover:text-slate-600 transition-colors">
            <i class="fa-solid fa-arrow-left mr-2"></i> Retour à la connexion
        </a>
    </div>
    </div>
</x-app-layout>
