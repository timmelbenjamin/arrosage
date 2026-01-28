document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Récupération du contexte
    const ctx = window.mapSelectorContext;
    if (!ctx) return;

    const mapElement = document.getElementById('mapSelector') || document.getElementById('map');
    if (!mapElement) return;

    // 2. Initialisation de la carte
    const map = L.map(mapElement.id, {
        zoomControl: false,
        attributionControl: false,
        tap: true
    }).setView([48.8122, 7.7887], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 22,
        maxNativeZoom: 19
    }).addTo(map);

    // Force le recalcul de la taille
    setTimeout(() => {
        map.invalidateSize();
    }, 100);

    // 3. Variables communes
    const btnConfirm = document.getElementById('btnConfirm');
    let markers = [];
    let latlngs = [];
    let polygon = null;

    // ========================================
    // CAS A : SÉLECTION DE ZONE (Polygone)
    // ========================================
    if (ctx.type === 'zone') {
        
        // Gestion du clic pour dessiner
        map.on('click', function(e) {
            const marker = L.marker(e.latlng).addTo(map);
            markers.push(marker);
            latlngs.push([e.latlng.lat, e.latlng.lng]);
            drawPolygon('#10b981');
            updateButton();
        });

        // Reset
        window.resetMap = function() {
            markers.forEach(m => map.removeLayer(m));
            if (polygon) map.removeLayer(polygon);
            markers = [];
            latlngs = [];
            polygon = null;
            btnConfirm.disabled = true;
            btnConfirm.classList.replace('bg-emerald-500', 'bg-slate-400');
        };

        // Validation
        btnConfirm.addEventListener('click', function() {
            const posJson = JSON.stringify(latlngs);
            const name = encodeURIComponent(ctx.data.name);
            const zoneId = ctx.data.zoneId;

            let targetUrl = zoneId 
                ? `${ctx.data.baseUrl}/${zoneId}/edit`
                : ctx.data.createUrl;

            window.location.href = `${targetUrl}?name=${name}&position=${encodeURIComponent(posJson)}`;
        });
    }

// ========================================
// CAS B : SÉLECTION DE SOUS-ZONE (Polygone dans zone parente)
// ========================================
else if (ctx.type === 'subzone') {
    
    // 🔍 DEBUG : Vérifier le format des données
    console.log('Parent Zone:', ctx.data.parentZone);
    console.log('Type:', typeof ctx.data.parentZone);
    
    // Dessiner la zone parente en pointillés
    let parentZone = ctx.data.parentZone;
    
    // ✅ FIX : Parser si c'est une string JSON
    if (typeof parentZone === 'string') {
        try {
            parentZone = JSON.parse(parentZone);
        } catch (e) {
            console.error('Erreur parsing parentZone:', e);
        }
    }
    
    if (parentZone && Array.isArray(parentZone) && parentZone.length > 0) {
        console.log('✅ Dessin de la zone parente avec', parentZone.length, 'points');
        
        const parentPoly = L.polygon(parentZone, {
            color: '#64748b',
            weight: 2,
            dashArray: '8, 8',
            fillOpacity: 0.1,
            interactive: false
        }).addTo(map);
        
        setTimeout(() => {
            map.fitBounds(parentPoly.getBounds(), { padding: [50, 50] });
        }, 150);
    } else {
        console.warn('⚠️ Zone parente invalide ou vide:', parentZone);
    }

    // Dessiner les sous-zones existantes
    if (ctx.data.existingSubZones) {
        ctx.data.existingSubZones.forEach(sub => {
            let subPosition = sub.position;
            
            // ✅ FIX : Parser si c'est une string
            if (typeof subPosition === 'string') {
                try {
                    subPosition = JSON.parse(subPosition);
                } catch (e) {
                    console.error('Erreur parsing sous-zone position:', e);
                }
            }
            
            if (subPosition && Array.isArray(subPosition) && subPosition.length > 0) {
                L.polygon(subPosition, {
                    color: '#94a3b8',
                    weight: 1,
                    fillColor: '#0071fc',
                    fillOpacity: 0.3,
                    interactive: true
                }).addTo(map).bindTooltip(sub.nom, {
                    sticky: true,
                    className: 'text-[10px] font-bold'
                });
            }
        });
    }

    const randomColor = ctx.data.color || '#' + Math.floor(Math.random() * 16777215).toString(16);

    // Gestion du clic pour dessiner
    map.on('click', function(e) {
        const marker = L.marker(e.latlng).addTo(map);
        markers.push(marker);
        latlngs.push([e.latlng.lat, e.latlng.lng]);
        drawPolygon(randomColor);
        updateButton();
    });

    // Reset
    window.resetMap = function() {
        markers.forEach(m => map.removeLayer(m));
        if (polygon) map.removeLayer(polygon);
        markers = [];
        latlngs = [];
        polygon = null;
        btnConfirm.disabled = true;
        btnConfirm.classList.replace('bg-emerald-500', 'bg-slate-400');
    };

    // Validation
    btnConfirm.addEventListener('click', function() {
        const params = new URLSearchParams(ctx.data.inputs);
        params.set('position', JSON.stringify(latlngs));

        const subZoneId = params.get('id');
        const isEditMode = params.has('edit_mode');

        let targetUrl = (isEditMode && subZoneId)
            ? `${ctx.data.baseUrl}/${subZoneId}/edit`
            : ctx.data.createUrl;

        window.location.href = `${targetUrl}?${params.toString()}`;
    });

    // Retour
    window.goBack = function() {
        const params = new URLSearchParams(ctx.data.inputs);
        const subZoneId = params.get('id');
        const isEditMode = params.has('edit_mode');

        let targetUrl = (isEditMode && subZoneId)
            ? `${ctx.data.baseUrl}/${subZoneId}/edit`
            : ctx.data.createUrl;

        window.location.href = `${targetUrl}?${params.toString()}`;
    };
}

    // ========================================
    // CAS C : SÉLECTION DE STATION (Point dans sous-zone)
    // ========================================
    else if (ctx.type === 'station') {
        
        let marker = null;

        // Dessiner la sous-zone parente
        if (ctx.data.subZonePosition) {
            const poly = L.polygon(ctx.data.subZonePosition, {
                color: '#10b981',
                weight: 3,
                dashArray: '5, 10',
                fillOpacity: 0.1,
                interactive: false
            }).addTo(map);

            setTimeout(() => {
                map.invalidateSize();
                map.fitBounds(poly.getBounds(), { padding: [50, 50] });
            }, 150);
        }

        // Gestion du clic pour placer le marqueur
        map.on('click', function(e) {
            if (marker) map.removeLayer(marker);

            marker = L.marker(e.latlng, {
                icon: L.divIcon({
                    className: 'custom-div-icon',
                    html: "<div class='w-6 h-6 bg-emerald-500 border-4 border-white rounded-full shadow-lg'></div>",
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                })
            }).addTo(map);

            btnConfirm.disabled = false;
            btnConfirm.classList.replace('bg-slate-400', 'bg-emerald-600');
        });

        // Validation
        btnConfirm.addEventListener('click', function() {
            if (!marker) return;

            const pos = marker.getLatLng();
            const urlParams = new URLSearchParams(window.location.search);

            urlParams.set('lat', pos.lat);
            urlParams.set('long', pos.lng);
            urlParams.set('sous_zone_id', ctx.data.subZoneId);

            const editId = urlParams.get('edit_id');
            let targetUrl = editId
                ? `${ctx.data.baseUrl}/${editId}/edit`
                : ctx.data.createUrl;

            window.location.href = `${targetUrl}?${urlParams.toString()}`;
        });

        // Retour
        window.goBack = () => window.history.back();
    }

    // ========================================
    // FONCTIONS UTILITAIRES
    // ========================================

    function drawPolygon(color) {
        if (polygon) map.removeLayer(polygon);
        
        if (latlngs.length >= 2) {
            polygon = L.polygon(latlngs, {
                color: color,
                fillColor: color,
                fillOpacity: ctx.type === 'subzone' ? 0.5 : 0.4,
                weight: 3
            }).addTo(map);
        }
    }

    function updateButton() {
        if (latlngs.length >= 3) {
            btnConfirm.disabled = false;
            btnConfirm.classList.replace('bg-slate-400', 'bg-emerald-500');
        }
    }
});