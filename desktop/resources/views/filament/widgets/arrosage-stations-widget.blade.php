<x-filament-widgets::widget>
    <x-filament::section>

        <style>
            /* --- VARIABLES DE STYLE (Compact & Filament Orange) --- */
            .spotify-widget {
                --bg-card: #ffffff;
                --border-color: #e5e7eb;
                --text-main: #1f2937;
                --text-sub: #6b7280;

                /* Couleurs d'action */
                --orange-main: #f97316; /* Play */
                --orange-hover: #ea580c;
                --stop-bg: #4b5563;    /* Stop (Gris foncé) */
                --stop-hover: #374151;
                --running-bg: #fff7ed; /* Fond carte quand actif */
            }

            :is(.dark) .spotify-widget {
                --bg-card: #18181b;
                --border-color: #27272a;
                --text-main: #f3f4f6;
                --text-sub: #9ca3af;
                --orange-main: #fb923c;
                --orange-hover: #f97316;
                --stop-bg: #3f3f46;
                --stop-hover: #52525b;
                --running-bg: #2c1810;
            }

            /* --- LAYOUT --- */
            .grid-layout {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
                gap: 0.75rem;
                font-family: inherit;
            }

            .header-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1rem;
            }
            .header-title {
                font-size: 1rem;
                font-weight: 700;
                color: var(--text-main);
                margin: 0;
            }

            /* --- CARTE COMPACTE --- */
            .control-card {
                background-color: var(--bg-card);
                border: 1px solid var(--border-color);
                border-radius: 8px;
                padding: 0.75rem 1rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                transition: background-color 0.2s, border-color 0.2s;
            }

            .control-card.is-running {
                background-color: var(--running-bg);
                border-color: var(--orange-main);
            }

            /* --- INFO GAUCHE --- */
            .info-col {
                display: flex;
                flex-direction: column;
                gap: 2px;
                overflow: hidden;
            }

            .station-nom {
                font-size: 0.9rem;
                font-weight: 600;
                color: var(--text-main);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .sub-info {
                font-size: 0.75rem;
                color: var(--text-sub);
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .separator {
                opacity: 0.3;
            }

            /* --- BOUTON ACTION (Rond) --- */
            .btn-toggle {
                flex-shrink: 0;
                width: 32px;
                height: 32px;
                border-radius: 50%;
                border: none;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s ease;
                color: white;
                margin-left: 10px;
            }

            /* État PLAY (Orange) */
            .btn-toggle.play {
                background-color: var(--orange-main);
                box-shadow: 0 2px 5px rgba(249, 115, 22, 0.3);
            }
            .btn-toggle.play:hover {
                background-color: var(--orange-hover);
                transform: scale(1.05);
            }

            /* État STOP (Gris/Noir) */
            .btn-toggle.stop {
                background-color: var(--stop-bg);
            }
            .btn-toggle.stop:hover {
                background-color: var(--stop-hover);
                transform: scale(1.05);
            }

            /* Icônes */
            .icon-strict {
                width: 14px;
                height: 14px;
            }

            /* Point qui pulse */
            .pulse-dot {
                width: 6px;
                height: 6px;
                background-color: var(--orange-main);
                border-radius: 50%;
                margin-right: 4px;
                animation: pulse 1.5s infinite;
            }

            @keyframes pulse {
                0% { opacity: 1; transform: scale(1); }
                50% { opacity: 0.5; transform: scale(1.2); }
                100% { opacity: 1; transform: scale(1); }
            }
        </style>

        <div class="spotify-widget">
            <div class="header-row">
                <h2 class="header-title">Contrôle Arrosage ({{ count($records) }})</h2>
            </div>

            <div class="grid-layout">
                @foreach($records as $record)
                    @php
                        $isRunning = in_array($record->id, $runningStations);
                        // 1. Calculer le total en minutes
                        $minutesTotal = ($record->station && $record->station->debit > 0)
                            ? round($record->volume / $record->station->debit)
                            : 0;

                        // 2. Formater le texte (Heures vs Minutes)
                        if ($minutesTotal >= 60) {
                            $heures = floor($minutesTotal / 60);
                            $minutesRestantes = $minutesTotal % 60;
                            // Ex: "1h 30" ou "2h"
                            $tempsAffiche = $minutesRestantes > 0 
                                ? "{$heures}h {$minutesRestantes}min" 
                                : "{$heures}h";
                        } else {
                            // Ex: "45 min"
                            $tempsAffiche = "{$minutesTotal} min";
                        }
                    @endphp

                    <div class="control-card {{ $isRunning ? 'is-running' : '' }}">
                        {{-- INFO --}}
                        <div class="info-col">
                            <div class="station-nom" title="{{ $record->station->nom }}">
                                {{ $record->station->nom }}
                            </div>

                            <div class="sub-info">
                                @if($isRunning)
                                    <div class="pulse-dot"></div>
                                    <span style="color: var(--orange-main); font-weight: bold;">En cours</span>
                                @else
                                    <span>{{ $record->station->sousZone->nom ?? 'Zone N/A' }}</span>
                                    <span class="separator">•</span>
                                    <span>{{ $tempsAffiche }}</span>
                                @endif
                            </div>
                        </div>

                        {{-- BOUTON --}}
                        <button
                            wire:click="toggleArrosage({{ $record->id }})"
                            class="btn-toggle {{ $isRunning ? 'stop' : 'play' }}"
                            title="{{ $isRunning ? 'Arrêter' : 'Lancer' }}"
                        >
                            @if($isRunning)
                                {{-- Carré Stop --}}
                                <x-heroicon-m-stop class="icon-strict" />
                            @else
                                {{-- Triangle Play --}}
                                <x-heroicon-m-play class="icon-strict" style="margin-left: 2px;" />
                            @endif
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

    </x-filament::section>
</x-filament-widgets::widget>
