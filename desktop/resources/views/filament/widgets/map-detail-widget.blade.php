<x-filament-widgets::widget>
    <x-filament::section>
        <div class="map-container" style="position: relative;">
            {{-- Bouton Géolocalisation --}}
            <button id="btn-locate" class="custom-locate-btn" type="button">
                <i class="fa-solid fa-location-crosshairs"></i>
            </button>

            <div id="map" style="height: 50vh; border: 1px solid #ccc; border-radius: 8px;" wire:ignore></div>
        </div>

        <style>
            .custom-locate-btn {
                position: absolute;
                top: 15px;
                right: 15px;
                z-index: 1000;
                background: white;
                border: 1px solid #e5e7eb;
                padding: 10px;
                border-radius: 50%;
                cursor: pointer;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                width: 40px;
                height: 40px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .custom-locate-btn i { color: #2563eb; font-size: 18px; }
            .dark .custom-locate-btn { background: #1f2937; border-color: #374151; }
        </style>

        @push('scripts')
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const points = @json($points);

                    // Initialisation : centre par défaut ou sur les points existants
                    var map = L.map('map').setView([48.8566, 2.3522], 13);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '© OpenStreetMap'
                    }).addTo(map);

                    // Si on a des points de polygone pour la sous-zone
                    if (points && points.length > 0) {
                        const polygon = L.polygon(points, {
                            color: '#2563eb',
                            fillColor: '#3b82f6',
                            fillOpacity: 0.3,
                            weight: 3
                        }).addTo(map);

                        // Zoom automatique sur la zone
                        map.fitBounds(polygon.getBounds(), { padding: [20, 20] });
                    }

                    // Géolocalisation
                    document.getElementById('btn-locate').addEventListener('click', function() {
                        navigator.geolocation.getCurrentPosition(function(pos) {
                            const latlng = [pos.coords.latitude, pos.coords.longitude];
                            map.flyTo(latlng, 16);
                            L.circleMarker(latlng, { color: 'blue', radius: 6 }).addTo(map);
                        });
                    });
                });
            </script>
        @endpush
    </x-filament::section>
</x-filament-widgets::widget>
