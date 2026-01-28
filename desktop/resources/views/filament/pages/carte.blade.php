<x-filament-panels::page>
    {{-- 1. Tout votre contenu HTML doit être ICI --}}
    <div
        x-data="map"
        x-init="initMap()"
        id="map"
        style="height: 500px; z-index: 1;"
        class="rounded-xl shadow-sm border border-gray-300 dark:border-gray-700"
        wire:ignore
    >
    </div>

    {{-- 2. Vos scripts doivent AUSSI être à l'intérieur de <x-filament-panels::page> --}}
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            // 1. Initialisation de la carte
            var map = L.map('map', {
                zoomControl: false,
                tap: true,
                attributionControl: false
            }).setView([48.8152, 7.7925], 14);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 22, // ✅ Autorise le zoom jusqu'à 22
                maxNativeZoom: 19 // ✅ Dit à Leaflet d'arrêter de charger de nouvelles images à 19 et d'agrandir les existantes après
            }).addTo(map);

            const zonesData = @json($zones);
            const subZoneLayers = L.layerGroup().addTo(map);

            function getSubZoneColor(id) {
                const colors = ['#2563eb', '#059669', '#d97706', '#7c3aed', '#db2777', '#0891b2', '#4d7c0f', '#c026d3'];
                return colors[id % colors.length];
            }

            // 3. Dessiner les Zones principales
            zonesData.forEach(zone => {
                if (!zone.position) return;

                const zonePoly = L.polygon(zone.position, {
                    color: '#1e293b',
                    weight: 2,
                    fillColor: '#334155',
                    fillOpacity: 0.15
                }).addTo(map);

                // ✅ IMPORTANT : Stocker l'instance pour pouvoir la manipuler plus tard
                zone.polyInstance = zonePoly;

                zonePoly.bindTooltip(zone.nom, {
                    permanent: true,
                    direction: 'center',
                    className: 'zone-label'
                });

                zonePoly.on('click', function(e) {
                    L.DomEvent.stopPropagation(e);

                    // 1. Réafficher tous les noms des autres zones d'abord
                    zonesData.forEach(z => {
                        if (z.polyInstance) z.polyInstance.openTooltip();
                    });

                    // 2. MASQUER le nom de la zone sur laquelle on vient de cliquer
                    zonePoly.closeTooltip();

                    // 3. Zoom
                    map.fitBounds(zonePoly.getBounds(), {
                        padding: [50, 50],
                        animate: true
                    });

                    // 4. Sous-zones
                    subZoneLayers.clearLayers();
                    if (zone.sous_zones) {
                        zone.sous_zones.forEach(sub => {
                            const subColor = getSubZoneColor(sub.id);
                            const subPoly = L.polygon(sub.position, {
                                color: subColor,
                                fillColor: subColor,
                                fillOpacity: 0.6,
                                weight: 3
                            }).addTo(subZoneLayers);

                            subPoly.bindTooltip(sub.nom, {
                                permanent: true,
                                direction: 'center',
                                className: 'subzone-label'
                            });

                            // Appliquer la couleur dynamique au label
                            subPoly.on('add', function() {
                                const tooltip = subPoly.getTooltip();
                                if (tooltip) {
                                    const el = tooltip.getElement();
                                    el.style.backgroundColor = subColor;
                                    el.style.borderColor = 'white';
                                }
                            });

                            subPoly.on('click', function(ev) {
                                L.DomEvent.stopPropagation(ev);
                                window.location.href = `sous-zones/${sub.id}`;
                            });
                        });
                    }
                });
            });

            // Reset au clic sur la carte
            map.on('click', function() {
                subZoneLayers.clearLayers();
                map.setZoom(13);
                // ✅ Réafficher tous les noms de zones
                zonesData.forEach(z => {
                    if (z.polyInstance) z.polyInstance.openTooltip();
                });
            });
        </script>
    @endpush
</x-filament-panels::page>
