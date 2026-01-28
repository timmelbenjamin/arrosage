document.addEventListener('DOMContentLoaded', function () {
    
    const zonesData = window.mapData ? window.mapData.zones : [];
    const capteursInitial = window.mapData ? window.mapData.capteurs : [];

    console.log('Zones chargées:', zonesData);
    console.log('Capteurs chargés:', capteursInitial);

    var map = L.map('map', {
        zoomControl: false,
        tap: true,
        attributionControl: false
    }).setView([48.8122, 7.7887], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 22,
        maxNativeZoom: 19
    }).addTo(map);

    setTimeout(() => {
        map.invalidateSize();
    }, 100);

    const userIcon = L.divIcon({
        className: 'user-location-marker',
        html: `
            <div style="position: relative; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;">
                <div style="position: absolute; width: 100%; height: 100%; background-color: rgba(59, 130, 246, 0.5); border-radius: 50%; animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite;"></div>
                <div style="position: relative; width: 12px; height: 12px; background-color: #2563eb; border: 2px solid white; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>
            </div>
        `,
        iconSize: [20, 20],
        iconAnchor: [10, 10]
    });

    const style = document.createElement('style');
    style.innerHTML = `@keyframes ping { 75%, 100% { transform: scale(2); opacity: 0; } }`;
    document.head.appendChild(style);

    let userMarker = null;
    const btnLocate = document.getElementById('btn-locate');

    if (btnLocate) {
        btnLocate.addEventListener('click', function() {
            if (!navigator.geolocation) {
                alert("Votre navigateur ne supporte pas la géolocalisation.");
                return;
            }
            const originalIcon = btnLocate.innerHTML;
            btnLocate.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-xl text-blue-600"></i>';

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    if (userMarker) map.removeLayer(userMarker);
                    
                    userMarker = L.marker([lat, lng], {icon: userIcon}).addTo(map);
                    userMarker.setZIndexOffset(1000);

                    map.flyTo([lat, lng], 18, { animate: true, duration: 1.5 });
                    btnLocate.innerHTML = originalIcon;
                },
                function(error) {
                    let msg = "Impossible de vous localiser.";
                    if(error.code === 1) msg = "Autorisation refusée.";
                    alert(msg);
                    btnLocate.innerHTML = originalIcon;
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        });
    }

    const subZoneLayers = L.layerGroup().addTo(map);
    const zoneLayers = L.layerGroup().addTo(map); 
    const capteursMarkers = {};

    const capteurIcon = L.divIcon({
        className: 'custom-div-icon',
        html: `<div class="capteur-radar-wrapper"><div class="capteur-dot"></div></div>`,
        iconSize: [20, 20],
        iconAnchor: [10, 10]
    });

    function updateCapteurOnMap(data) {
        if (!data.latitude || !data.longitude) return;
const name = data.deviceName;
        const sensorId = data.id; 
        
        const baseUrl = window.routeCapteurShow || "capteurs/:id";
        const sensorUrl = baseUrl.replace(':id', sensorId);

        const popupContent = `
            <div class="p-2 text-center">
                <a href="${sensorUrl}" class="block group" style="text-decoration: none;">
                    <div class="font-black text-emerald-600 group-hover:text-emerald-800 uppercase tracking-tight transition-colors">
                        ${name}
                    </div>
                </a>
            </div>
        `;
        if (capteursMarkers[name]) {
            capteursMarkers[name].setLatLng([data.latitude, data.longitude]);
            capteursMarkers[name].getPopup().setContent(popupContent);
        } else {
            const marker = L.marker([data.latitude, data.longitude], { icon: capteurIcon }).addTo(map);
            marker.bindPopup(popupContent);
            capteursMarkers[name] = marker;
        }
    }

    capteursInitial.forEach(c => updateCapteurOnMap(c));

    function getSubZoneColor(id) {
        const colors = ['#2563eb', '#059669', '#d97706', '#7c3aed', '#db2777'];
        return colors[id % colors.length];
    }

    let isSubZoneViewActive = false;

    zonesData.forEach(zone => {
        let position = zone.position;
        if (typeof position === 'string') {
            try {
                position = JSON.parse(position);
            } catch (e) {
                console.error('Erreur parsing zone position:', e, zone);
                return;
            }
        }

        if (!position || !Array.isArray(position) || position.length === 0) {
            console.warn('Zone sans position valide:', zone);
            return;
        }

        console.log('✅ Dessin de la zone:', zone.nom, 'avec', position.length, 'points');

        const zonePoly = L.polygon(position, {
            color: '#1e293b', 
            weight: 2, 
            fillColor: '#334155', 
            fillOpacity: 0.1
        }).addTo(zoneLayers);

        zone.polyInstance = zonePoly;
        zonePoly.bindTooltip(zone.nom, { permanent: true, direction: 'center', className: 'zone-label' });

        zonePoly.on('click', function(e) {
            L.DomEvent.stopPropagation(e);
            
            isSubZoneViewActive = true;
            
            zonePoly.closeTooltip();
            
            map.fitBounds(zonePoly.getBounds(), { padding: [50, 50], animate: true });

            subZoneLayers.clearLayers();
            
            if (zone.sous_zones && zone.sous_zones.length > 0) {
                zone.sous_zones.forEach(sub => {
                    let subPosition = sub.position;
                    if (typeof subPosition === 'string') {
                        try {
                            subPosition = JSON.parse(subPosition);
                        } catch (e) {
                            console.error('Erreur parsing sous-zone position:', e);
                            return;
                        }
                    }

                    if (!subPosition || !Array.isArray(subPosition)) return;

                    const subColor = getSubZoneColor(sub.id);
                    const subPoly = L.polygon(subPosition, { 
                        color: subColor, 
                        fillColor: subColor, 
                        fillOpacity: 0.5, 
                        weight: 3 
                    }).addTo(subZoneLayers);
                    
                    subPoly.bindTooltip(sub.nom, { 
                        permanent: true, 
                        direction: 'center', 
                        className: 'subzone-label' 
                    });
                    
                    subPoly.on('click', (ev) => {
                        L.DomEvent.stopPropagation(ev);
                        window.location.href = `sous-zones/${sub.id}`;
                    });

                    if (sub.stations && sub.stations.length > 0) {
                        sub.stations.forEach(station => {
                            if (station.lat && station.long) {
                                L.marker([station.lat, station.long], {
                                    icon: L.divIcon({
                                        className: 'station-marker-wrapper',
                                        html: `<div class="w-7 h-7 bg-white border-2 border-blue-500 rounded-full flex items-center justify-center text-blue-500 text-[10px]"><i class="fa-solid fa-shower"></i></div>`,
                                        iconSize: [24, 24]
                                    })
                                }).addTo(subZoneLayers).on('click', (ev) => {
                                    L.DomEvent.stopPropagation(ev);
                                    window.location.href = `stations/${station.id}`;
                                });
                            }
                        });
                    }
                });
            }
        });
    });

    map.on('click', function() {
        if (isSubZoneViewActive) {
            subZoneLayers.clearLayers();
            
            zonesData.forEach(z => { 
                if (z.polyInstance) {
                    z.polyInstance.openTooltip();
                }
            });
            
            map.setView([48.8122, 7.7887], 13, { animate: true });
            
            isSubZoneViewActive = false;
        }
    });
});