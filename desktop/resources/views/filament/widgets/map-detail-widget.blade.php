<x-filament-widgets::widget>
    <x-filament::section>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

        <div 
            x-data="{ 
                mapId: 'map-{{ $this->getId() }}',
                btnId: 'btn-locate-{{ $this->getId() }}',
                points: @js($points)
            }"
            x-init="
                setTimeout(() => {
                    if (typeof L === 'undefined') return;
                    
                    const mapEl = document.getElementById(mapId);
                    if (!mapEl) return;
                    
                    const map = L.map(mapId).setView([48.8566, 2.3522], 13);
                    
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '© OpenStreetMap'
                    }).addTo(map);
                    
                    setTimeout(() => map.invalidateSize(), 200);
                    
                    if (points && points.length > 0) {
                        const polygon = L.polygon(points, {
                            color: '#2563eb',
                            fillColor: '#3b82f6',
                            fillOpacity: 0.3,
                            weight: 3
                        }).addTo(map);
                        
                        setTimeout(() => {
                            map.fitBounds(polygon.getBounds(), { padding: [20, 20] });
                        }, 300);
                    }
                }, 500);
            "
            class="map-container" 
            style="position: relative;"
        >

            <div :id="mapId" style="height: 50vh; width: 100%; border: 1px solid #ccc; border-radius: 8px;" wire:ignore></div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>