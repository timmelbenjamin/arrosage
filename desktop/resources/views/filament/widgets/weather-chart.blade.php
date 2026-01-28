<x-filament-widgets::widget>
    <x-filament::section icon="heroicon-o-sun" heading="Prévisions Météo (7 jours)">
        {{-- On utilise style="display: grid" pour contourner l'absence de config Tailwind --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 1rem;">

            @forelse($forecasts as $day)
                <div class="flex flex-col items-center p-4 rounded-xl bg-gray-50 dark:bg-white/5 border border-gray-100 dark:border-white/10 text-center">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        {{ $day['date']->isoFormat('ddd D MMM') }}
                    </span>

                    <div class="my-3 text-3xl">
                        @if($day['condition'] === 'sunny') ☀️
                        @elseif($day['condition'] === 'cloudy') ☁️
                        @else 🌧️ @endif
                    </div>

                    <div class="text-xl font-bold">
                        {{ $day['temp'] }}°C
                    </div>

                    <div class="mt-2 text-xs">
                        @if($day['rain'] > 0)
                            <span class="text-blue-500 font-bold">💧 {{ $day['rain'] }} mm</span>
                        @else
                            <span class="text-gray-400 uppercase tracking-widest" style="font-size: 0.6rem;">Sec</span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Aucune donnée disponible.</p>
            @endforelse

        </div>
    </x-filament::section>
</x-filament-widgets::widget>
