<x-filament-panels::page>
    <div class="map-container" style="position: relative;">
        {{-- Bouton Géolocalisation en CSS pur --}}
        <button id="btn-locate" class="custom-locate-btn">
            <i class="fa-solid fa-location-crosshairs"></i>
        </button>

        <div id="map" style="height: 70vh; border: 1px solid #ccc; border-radius: 8px;" wire:ignore></div>
    </div>

    @push('scripts')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

        <style>
            /* Style du bouton de localisation */
            .custom-locate-btn {
                position: absolute;
                top: 15px;
                right: 15px;
                z-index: 1000;
                background: white;
                border: 1px solid #ccc;
                padding: 10px;
                border-radius: 50%;
                cursor: pointer;
                box-shadow: 0 2px 5px rgba(0,0,0,0.2);
                width: 45px;
                height: 45px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .custom-locate-btn i { color: #2563eb; font-size: 20px; }

            /* Style des Capteurs (Pulse Vert) */
            .capteur-icon-container { position: relative; width: 20px; height: 20px; }
            .capteur-pulse {
                position: absolute;
                width: 20px;
                height: 20px;
                background: rgba(16, 185, 129, 0.4);
                border-radius: 50%;
                animation: map-ping 1.5s infinite;
            }
            .capteur-dot {
                position: absolute;
                top: 5px;
                left: 5px;
                width: 10px;
                height: 10px;
                background: #10b981;
                border: 2px solid white;
                border-radius: 50%;
            }

            /* Style des Stations (Douchettes) */
            .station-icon-wrapper {
                background: white;
                border: 2px solid #2563eb;
                border-radius: 50%;
                width: 26px;
                height: 26px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #2563eb;
            }

            @keyframes map-ping {
                75%, 100% { transform: scale(2.5); opacity: 0; }
            }

            .zone-label, .subzone-label {
                background: white;
                padding: 2px 8px;
                border-radius: 4px;
                font-weight: bold;
                border: 1px solid #999;
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const zonesData = @json($zones);
                const capteursInitial = @json($capteurs);

                console.log("Zones reçues:", zonesData);
                console.log("Capteurs reçus:", capteursInitial);

                var map = L.map('map', { zoomControl: true }).setView([48.8122, 7.7887], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 22,
                    maxNativeZoom: 19
                }).addTo(map);

                const subZoneLayers = L.layerGroup().addTo(map);
                const zoneLayers = L.layerGroup().addTo(map);

                // --- GÉOLOCALISATION ---
                document.getElementById('btn-locate').addEventListener('click', function() {
                    navigator.geolocation.getCurrentPosition(function(pos) {
                        const latlng = [pos.coords.latitude, pos.coords.longitude];
                        map.flyTo(latlng, 17);
                        L.circleMarker(latlng, { color: 'blue', radius: 8 }).addTo(map);
                    });
                });

                // --- CAPTEURS (Affichage immédiat) ---
                capteursInitial.forEach(c => {
                    const lat = c.latitude || c.lat; // vérifie les deux noms possibles
                    const lng = c.longitude || c.lng || c.long;

                    if(lat && lng) {
                        L.marker([lat, lng], {
                            icon: L.divIcon({
                                className: '',
                                html: '<div class="capteur-icon-container"><div class="capteur-pulse"></div><div class="capteur-dot"></div></div>',
                                iconSize: [20, 20],
                                iconAnchor: [10, 10]
                            })
                        }).bindPopup(`<b>${c.deviceName || 'Capteur'}</b>`).addTo(map);
                    }
                });

                // --- ZONES ---
                zonesData.forEach(zone => {
                    let pos = typeof zone.position === 'string' ? JSON.parse(zone.position) : zone.position;
                    if (!pos) return;

                    const zonePoly = L.polygon(pos, {
                        color: '#1e293b',
                        weight: 2,
                        fillColor: '#334155',
                        fillOpacity: 0.1
                    }).addTo(zoneLayers);

                    zone.polyInstance = zonePoly;
                    zonePoly.bindTooltip(zone.nom, { permanent: true, direction: 'center', className: 'zone-label' });

                    zonePoly.on('click', function(e) {
                        L.DomEvent.stopPropagation(e);
                        subZoneLayers.clearLayers();
                        zonePoly.closeTooltip();
                        map.fitBounds(zonePoly.getBounds(), { padding: [30, 30] });

                        // --- DANS LA BOUCLE DES SOUS-ZONES (quand on clique sur une zone) ---
if (zone.sous_zones) {
    zone.sous_zones.forEach(sub => {
        let subPos = typeof sub.position === 'string' ? JSON.parse(sub.position) : sub.position;
        if (!subPos) return;

        // 1. DESSINER LE POLYGONE DE LA SOUS-ZONE
        const subPoly = L.polygon(subPos, {
            color: '#2563eb',
            fillOpacity: 0.4,
            weight: 2
        }).addTo(subZoneLayers);

        // 2. AFFICHER LE NOM (On force l'affichage permanent)
        subPoly.bindTooltip(sub.nom, {
            permanent: true,
            direction: 'center',
            className: 'subzone-label' // Assure-toi que cette classe est dans ton <style>
        }).openTooltip();

        // 3. ACTIONS AU CLIC SUR LA SOUS-ZONE
        subPoly.on('click', (ev) => {
            L.DomEvent.stopPropagation(ev);
            window.location.href = `/admin/sous-zones/${sub.id}`;
        });

        // 4. DESSINER LES STATIONS (SI ELLES EXISTENT)
        if (sub.stations && sub.stations.length > 0) {
            sub.stations.forEach(st => {
                if (st.lat && st.long) {
                    L.marker([st.lat, st.long], {
                        icon: L.divIcon({
                            className: 'station-icon',
                            html: `
                                <div style="background: white; border: 2px solid #2563eb; border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                                    <i class="fa-solid fa-shower" style="color: #2563eb; font-size: 12px;"></i>
                                </div>`,
                            iconSize: [28, 28],
                            iconAnchor: [14, 14]
                        }),
                        zIndexOffset: 1000
                    })
                    .bindPopup(`<b>Station</b> ID: ${st.id}`)
                    .addTo(subZoneLayers);
                }
            });
        }
    });
}
                    });
                });

                map.on('click', () => {
                    subZoneLayers.clearLayers();
                    zonesData.forEach(z => z.polyInstance?.openTooltip());
                });
            });
        </script>
    @endpush
</x-filament-panels::page>
