document.addEventListener('DOMContentLoaded', function() {
    
    const ctx = window.mapContext;
    const mapElement = document.getElementById('detailsMap');
    const miniMapElement = document.getElementById('miniMap');

    const targetMapId = mapElement ? 'detailsMap' : (miniMapElement ? 'miniMap' : null);

    if (!ctx || !targetMapId) return;

    var map = L.map(targetMapId, {
        zoomControl: false,
        attributionControl: false,
        tap: true
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { 
        maxZoom: 20,
        maxNativeZoom: 19
    }).addTo(map);

    setTimeout(() => {
        map.invalidateSize();
    }, 100);

    if (ctx.type === 'polygon' && ctx.data) {
        const poly = L.polygon(ctx.data, {
            color: '#2563eb', fillColor: '#2563eb', fillOpacity: 0.2, weight: 3
        }).addTo(map);
        map.fitBounds(poly.getBounds(), { padding: [20, 20] });
    }

    else if (ctx.type === 'point' && ctx.data.lat) {
        const lat = ctx.data.lat;
        const lng = ctx.data.lng;
        const icon = createCustomIcon('#3b82f6'); 
        L.marker([lat, lng], { icon: icon }).addTo(map);
        map.setView([lat, lng], 17);
    }

    else if (ctx.type === 'station' && ctx.data.station && ctx.data.zone) {
        
        if (ctx.data.zone.length > 0) {
            const poly = L.polygon(ctx.data.zone, {
                color: '#64748b',
                fillColor: '#64748b',
                fillOpacity: 0.1,
                weight: 2,
                dashArray: '5, 5'
            }).addTo(map);
            
            map.fitBounds(poly.getBounds(), { padding: [40, 40] });
        }

        if (ctx.data.station.lat && ctx.data.station.lng) {
            const lat = ctx.data.station.lat;
            const lng = ctx.data.station.lng;
            
            const icon = createCustomIcon('#10b981');
            L.marker([lat, lng], { icon: icon }).addTo(map);
        }
    }

    function createCustomIcon(color) {
        return L.divIcon({
            className: 'custom-div-icon',
            html: `<div style='background-color:${color}; width: 16px; height: 16px; border-radius: 50%; border: 3px solid white; box-shadow: 0 4px 6px rgba(0,0,0,0.3);'></div>`,
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        });
    }
});