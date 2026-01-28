<x-filament-widgets::widget>
    <x-filament::section>
        <div wire:ignore>
            {{-- On utilise un ID unique basé sur l'ID de la sous-zone pour éviter les conflits --}}
            <div id="map-{{ $record->id }}"
                 style="height: 400px; width: 100%; background: #1a1a1a; border-radius: 8px;">
            </div>
        </div>

        <script>
            // On attend que tout soit chargé, y compris les scripts du Body End
            window.addEventListener('load', function() {
                initLeafletWidget();
            });

            // On définit la fonction globalement pour pouvoir la rappeler si besoin
            function initLeafletWidget() {
                const mapId = "map-{{ $record->id }}";
                const points = @json($points);
                const nom = "{{ $nom }}";

                const container = document.getElementById(mapId);
                if (!container || points.length === 0) return;

                // Si une carte existe déjà sur cet élément, on ne fait rien
                if (container._leaflet_id) return;

                const map = L.map(mapId, {
                    zoomControl: true,
                    attributionControl: false
                });

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19
                }).addTo(map);

                const polygon = L.polygon(points, {
                    color: '#fbbf24', // Ambre comme ton thème primary
                    fillOpacity: 0.3,
                    weight: 3
                }).addTo(map);

                // On ajuste la vue
                map.fitBounds(polygon.getBounds(), { padding: [20, 20] });

                // On force le rafraîchissement des tuiles
                setTimeout(() => {
                    map.invalidateSize();
                }, 200);
            }

            // Pour Filament : au cas où le chargement DOM est déjà passé
            if (document.readyState === "complete") {
                initLeafletWidget();
            }
        </script>

        <style>
            /* Correction indispensable pour l'affichage des tuiles avec Tailwind */
            .leaflet-container img {
                max-width: none !important;
                max-height: none !important;
            }
        </style>
    </x-filament::section>
</x-filament-widgets::widget>
