<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Prévisions Météo</x-slot>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4 text-center">
            @foreach($forecasts as $forecast)
                <div class="flex flex-col items-center p-2 rounded-xl bg-gray-50 dark:bg-gray-800 border border-gray-100 dark:border-gray-700">
                    <span class="text-sm font-medium text-gray-500 uppercase">
                        {{ $forecast['date']->isoFormat('ddd D') }}
                    </span>

                    <div class="my-3">
                        @if($forecast['condition'] === 'sunny')
                            <x-heroicon-o-sun class="w-10 h-10 text-yellow-500" />
                        @elseif($forecast['condition'] === 'rainy')
                            <x-heroicon-o-cloud-arrow-down class="w-10 h-10 text-blue-500" />
                        @else
                            <x-heroicon-o-cloud class="w-10 h-10 text-gray-400" />
                        @endif
                    </div>

                    <div class="text-2xl font-bold">{{ $forecast['temp'] }}°C</div>

                    <div class="mt-2 text-xs space-y-1">
                        <div class="flex items-center justify-center text-blue-600">
                            <x-heroicon-m-drop class="w-3 h-3 mr-1" />
                            {{ $forecast['proba'] }}%
                        </div>
                        <div class="text-gray-400">
                            {{ $forecast['wind'] }} m/s
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
