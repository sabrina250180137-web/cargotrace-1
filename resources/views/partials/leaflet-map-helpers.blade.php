<style>
    .cargotrace-map-tooltip.leaflet-tooltip {
        background: rgba(15, 23, 42, 0.94);
        border: 1px solid rgba(148, 163, 184, 0.25);
        border-radius: 10px;
        color: #f8fafc;
        padding: 8px 10px;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.35);
        font-family: inherit;
        white-space: normal;
        min-width: 190px;
        max-width: 260px;
    }
    .cargotrace-map-tooltip.leaflet-tooltip-top::before {
        border-top-color: rgba(15, 23, 42, 0.94);
    }
    .cargotrace-map-popup .leaflet-popup-content-wrapper {
        border-radius: 12px;
        box-shadow: 0 12px 30px -6px rgba(15, 23, 42, 0.25);
        padding: 2px;
    }
    .cargotrace-map-popup .leaflet-popup-content {
        margin: 10px 12px;
        min-width: 210px;
        font-family: inherit;
    }
</style>

<script>
window.CargoTraceMap = (function () {
    const revGeoUrl = @json(route('maps.reverse-geocode'));
    const memCache = new Map();
    const inflight = new Map();
    const queue = [];
    let processingQueue = false;

    function esc(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function coordKey(lat, lng) {
        return `${Number(lat).toFixed(3)}_${Number(lng).toFixed(3)}`;
    }

    function getSessionCached(key) {
        try {
            const raw = sessionStorage.getItem(`ct_geo_${key}`);
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            return null;
        }
    }

    function setSessionCached(key, val) {
        try {
            sessionStorage.setItem(`ct_geo_${key}`, JSON.stringify(val));
        } catch (e) {
            // Ignore storage quota errors
        }
    }

    async function processQueue() {
        if (processingQueue) return;
        processingQueue = true;

        while (queue.length > 0) {
            const job = queue.shift();
            try {
                const res = await fetch(`${revGeoUrl}?lat=${encodeURIComponent(job.lat)}&lng=${encodeURIComponent(job.lng)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                let data = null;
                if (res.ok) {
                    const json = await res.json();
                    if (json && json.success && json.data) {
                        data = json.data;
                    }
                }
                memCache.set(job.key, data);
                if (data) setSessionCached(job.key, data);
                job.resolve(data);
            } catch (e) {
                memCache.set(job.key, null);
                job.resolve(null);
            }
            // Gentle pacing for Nominatim fair-use when cache is cold
            await new Promise(r => setTimeout(r, 150));
        }

        processingQueue = false;
    }

    function reverseGeocode(lat, lng) {
        const key = coordKey(lat, lng);
        if (memCache.has(key)) {
            return Promise.resolve(memCache.get(key));
        }
        const stored = getSessionCached(key);
        if (stored) {
            memCache.set(key, stored);
            return Promise.resolve(stored);
        }
        if (inflight.has(key)) {
            return inflight.get(key);
        }

        const promise = new Promise((resolve) => {
            queue.push({ key, lat, lng, resolve });
            processQueue();
        }).finally(() => {
            inflight.delete(key);
        });

        inflight.set(key, promise);
        return promise;
    }

    function addBaseLayers(map) {
        const worldBounds = L.latLngBounds(L.latLng(-85, -180), L.latLng(85, 180));
        map.setMaxBounds(worldBounds);
        map.options.maxBoundsViscosity = 1.0;
        map.setMinZoom(2);

        // Esri World Street Map renders clear English country & city labels without any API key
        const esriWorldStreet = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            noWrap: true,
            bounds: worldBounds,
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, HERE, Garmin, USGS, Intermap, INCREMENT P, NRCan, Esri Japan, METI, Esri China (Hong Kong), Esri Korea, Esri (Thailand), NGCC, &copy; OpenStreetMap contributors'
        }).addTo(map);

        const osmLatin = L.tileLayer('https://tile.openstreetmap.de/{z}/{x}/{y}.png', {
            maxZoom: 18,
            noWrap: true,
            bounds: worldBounds,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        });

        const osmStandard = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            noWrap: true,
            bounds: worldBounds,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        });

        L.control.layers(
            {
                'Clear Country Labels (World Street)': esriWorldStreet,
                'OpenStreetMap (Latin Labels)': osmLatin,
                'OpenStreetMap Standard': osmStandard
            },
            null,
            { position: 'topright', collapsed: true }
        ).addTo(map);

        const container = map.getContainer();
        if (typeof ResizeObserver !== 'undefined' && container) {
            const ro = new ResizeObserver(() => map.invalidateSize({ animate: false }));
            ro.observe(container);
        }
        window.addEventListener('resize', () => map.invalidateSize({ animate: false }));
        setTimeout(() => map.invalidateSize({ animate: false }), 150);

        return esriWorldStreet;
    }

    function flagImgHtml(countryCode, countryName) {
        if (!countryCode || !/^[a-z]{2}$/i.test(countryCode)) {
            return '';
        }
        const cc = countryCode.toLowerCase();
        return `<img src="https://flagcdn.com/24x18/${cc}.png" srcset="https://flagcdn.com/48x36/${cc}.png 2x" width="20" height="15" alt="${esc(countryName || cc.toUpperCase())}" style="display:inline-block;border-radius:2px;box-shadow:0 0 0 1px rgba(148,163,184,0.35);vertical-align:middle;flex-shrink:0;" onerror="this.style.display='none'">`;
    }

    function statusBadge(status, isDelayed, dark = false) {
        const bg = isDelayed
            ? (dark ? 'rgba(225,29,72,0.22)' : '#ffe4e6')
            : (dark ? 'rgba(59,130,246,0.22)' : '#dbeafe');
        const fg = isDelayed
            ? (dark ? '#fda4af' : '#be123c')
            : (dark ? '#93c5fd' : '#1d4ed8');
        const delayedTag = isDelayed ? ' • DELAYED' : '';
        return `<span style="display:inline-block;padding:1px 6px;border-radius:9999px;font-size:10px;font-weight:700;background:${bg};color:${fg};">${esc(status)}${delayedTag}</span>`;
    }

    function buildTooltipHtml(opts) {
        const flag = flagImgHtml(opts.countryCode, opts.country);
        const countryText = opts.country ? esc(opts.country) : 'Resolving country...';
        const placeText = esc(opts.place || '-');
        const roleText = opts.roleLabel ? `<span style="color:#94a3b8;font-size:10px;font-weight:600;text-transform:uppercase;">${esc(opts.roleLabel)}</span>` : '';

        return `
            <div style="line-height:1.35;">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;margin-bottom:4px;">
                    <span style="font-weight:700;font-size:11px;color:#fff;">${esc(opts.shipmentNumber || '')}</span>
                    ${roleText}
                </div>
                <div style="display:flex;align-items:center;gap:6px;margin-bottom:3px;">
                    ${flag}
                    <span style="font-weight:600;font-size:11px;color:#e2e8f0;">${countryText}</span>
                </div>
                <div style="font-size:11px;color:#cbd5e1;margin-bottom:5px;">${placeText}</div>
                <div>${statusBadge(opts.status, opts.isDelayed, true)}</div>
            </div>
        `;
    }

    function buildPopupHtml(opts) {
        const flag = flagImgHtml(opts.countryCode, opts.country);
        const countryText = opts.country ? esc(opts.country) : 'Resolving via Nominatim...';
        const placeText = esc(opts.place || '-');
        const metaLines = [];
        if (opts.carrier) metaLines.push(`<div><span style="color:#64748b;">Carrier:</span> <strong>${esc(opts.carrier)}</strong></div>`);
        if (opts.eta) metaLines.push(`<div><span style="color:#64748b;">ETA:</span> <strong>${esc(opts.eta)}</strong></div>`);
        if (opts.time) metaLines.push(`<div><span style="color:#64748b;">Time:</span> ${esc(opts.time)}</div>`);
        if (opts.description) metaLines.push(`<div style="color:#475569;font-style:italic;margin-top:3px;">${esc(opts.description)}</div>`);
        const linkHtml = opts.url ? `<div style="margin-top:6px;"><a href="${esc(opts.url)}" style="color:#4f46e5;font-weight:600;text-decoration:none;">View shipment details →</a></div>` : '';

        return `
            <div style="line-height:1.4;font-size:12px;color:#0f172a;">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:5px;">
                    <strong style="font-size:13px;">${esc(opts.shipmentNumber || opts.roleLabel || 'Shipment Point')}</strong>
                    ${opts.roleLabel ? `<span style="font-size:10px;font-weight:700;color:#475569;background:#f1f5f9;padding:1px 6px;border-radius:6px;">${esc(opts.roleLabel)}</span>` : ''}
                </div>
                <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;">
                    ${flag}
                    <span style="font-weight:600;color:#1e293b;">${countryText}</span>
                </div>
                <div style="color:#334155;margin-bottom:6px;"><strong>Port/City:</strong> ${placeText}</div>
                <div style="margin-bottom:6px;">${statusBadge(opts.status, opts.isDelayed, false)}</div>
                <div style="font-size:11px;color:#334155;">${metaLines.join('')}</div>
                ${linkHtml}
            </div>
        `;
    }

    function attachGeoMarker(marker, lat, lng, options) {
        const opts = Object.assign({}, options);
        marker.bindTooltip(buildTooltipHtml(opts), {
            direction: 'top',
            offset: [0, -6],
            opacity: 0.98,
            className: 'cargotrace-map-tooltip'
        });
        marker.bindPopup(buildPopupHtml(opts), {
            className: 'cargotrace-map-popup'
        });

        if (!opts.countryCode) {
            reverseGeocode(lat, lng).then((geo) => {
                if (!geo) return;
                opts.countryCode = geo.country_code || opts.countryCode;
                opts.country = geo.country || opts.country;
                if ((!opts.place || opts.place === '-') && geo.city) {
                    opts.place = geo.city;
                }
                marker.setTooltipContent(buildTooltipHtml(opts));
                marker.setPopupContent(buildPopupHtml(opts));
            });
        }
        return marker;
    }

    function renderCorridorShipments(map, layerGroup, shipments, shouldFitBounds = false, radius = 4) {
        layerGroup.clearLayers();
        const bounds = [];

        shipments.forEach(s => {
            const originLatLng = [s.origin.lat, s.origin.lng];
            const destLatLng = [s.destination.lat, s.destination.lng];
            bounds.push(originLatLng, destLatLng);

            const originPlace = s.origin.name
                ? `${s.origin.name} (${s.origin.code})`
                : `${s.origin.city} (${s.origin.code})`;
            const destPlace = s.destination.name
                ? `${s.destination.name} (${s.destination.code})`
                : `${s.destination.city} (${s.destination.code})`;

            attachGeoMarker(
                L.circleMarker(originLatLng, { radius, color: '#4f46e5', fillColor: '#4f46e5', fillOpacity: 0.92 }),
                s.origin.lat,
                s.origin.lng,
                {
                    roleLabel: 'ORIGIN',
                    shipmentNumber: s.shipment_number,
                    countryCode: s.origin.country_code,
                    country: s.origin.country,
                    place: originPlace,
                    status: s.status,
                    isDelayed: s.is_delayed,
                    carrier: s.carrier,
                    eta: s.eta,
                    url: s.url
                }
            ).addTo(layerGroup);

            attachGeoMarker(
                L.circleMarker(destLatLng, { radius, color: '#10b981', fillColor: '#10b981', fillOpacity: 0.92 }),
                s.destination.lat,
                s.destination.lng,
                {
                    roleLabel: 'DESTINATION',
                    shipmentNumber: s.shipment_number,
                    countryCode: s.destination.country_code,
                    country: s.destination.country,
                    place: destPlace,
                    status: s.status,
                    isDelayed: s.is_delayed,
                    carrier: s.carrier,
                    eta: s.eta,
                    url: s.url
                }
            ).addTo(layerGroup);

            const traveledPoints = [originLatLng];
            const waypoints = Array.isArray(s.waypoints) ? s.waypoints : [];
            waypoints.forEach((wp, idx) => {
                const wpLatLng = [wp.lat, wp.lng];
                traveledPoints.push(wpLatLng);
                bounds.push(wpLatLng);

                // Intermediate waypoint markers (latest is rendered as current marker below)
                if (idx < waypoints.length - 1) {
                    attachGeoMarker(
                        L.circleMarker(wpLatLng, { radius: Math.max(3, radius - 1), color: '#64748b', fillColor: '#94a3b8', fillOpacity: 0.85 }),
                        wp.lat,
                        wp.lng,
                        {
                            roleLabel: 'WAYPOINT',
                            shipmentNumber: s.shipment_number,
                            countryCode: wp.country_code,
                            country: wp.country,
                            place: wp.location,
                            status: s.status,
                            isDelayed: s.is_delayed,
                            carrier: s.carrier,
                            time: wp.occurred_at,
                            url: s.url
                        }
                    ).addTo(layerGroup);
                }
            });

            if (traveledPoints.length > 1) {
                L.polyline(traveledPoints, {
                    color: s.is_delayed ? '#e11d48' : '#2563eb',
                    weight: 2.5,
                    opacity: 0.85
                }).addTo(layerGroup);
            }

            const lastKnown = traveledPoints[traveledPoints.length - 1];
            L.polyline([lastKnown, destLatLng], {
                color: s.is_delayed ? '#f59e0b' : '#6366f1',
                weight: 2,
                opacity: 0.6,
                dashArray: '5, 5'
            }).addTo(layerGroup);

            if (s.current) {
                const curLatLng = [s.current.lat, s.current.lng];
                const isActive = s.status === 'IN_TRANSIT' || s.status === 'PICKED_UP';
                const currentMarker = isActive
                    ? L.marker(curLatLng, {
                        icon: L.divIcon({
                            className: '',
                            html: `<div class="pulse-marker ${s.is_delayed ? 'delayed' : ''}"></div>`,
                            iconSize: [14, 14],
                            iconAnchor: [7, 7]
                        })
                    })
                    : L.circleMarker(curLatLng, { radius: radius + 1, color: '#0ea5e9', fillColor: '#0ea5e9', fillOpacity: 0.92 });

                attachGeoMarker(currentMarker, s.current.lat, s.current.lng, {
                    roleLabel: 'CURRENT',
                    shipmentNumber: s.shipment_number,
                    countryCode: s.current.country_code,
                    country: s.current.country,
                    place: s.current.location,
                    status: s.status,
                    isDelayed: s.is_delayed,
                    carrier: s.carrier,
                    eta: s.eta,
                    time: s.current.occurred_at,
                    url: s.url
                }).addTo(layerGroup);
            }
        });

        if (shouldFitBounds && bounds.length > 0) {
            map.fitBounds(bounds, { padding: [24, 24] });
        }
    }

    return {
        addBaseLayers,
        reverseGeocode,
        attachGeoMarker,
        renderCorridorShipments
    };
})();
</script>
