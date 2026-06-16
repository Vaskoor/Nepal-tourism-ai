'use client';
import { useEffect, useRef, useState } from 'react';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

export function TouristMap({ assets, onMarkerClick }) {
  const mapRef = useRef(null);
  const [map, setMap] = useState(null);

  useEffect(() => {
    if (!mapRef.current) return;
    const leafletMap = L.map(mapRef.current).setView([28.3949, 84.1240], 8); // Nepal center
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a>'
    }).addTo(leafletMap);
    setMap(leafletMap);
    return () => leafletMap.remove();
  }, []);

  useEffect(() => {
    if (!map || !assets) return;
    assets.forEach(asset => {
      if (asset.location && asset.location.lat && asset.location.lng) {
        const marker = L.marker([asset.location.lat, asset.location.lng]).addTo(map);
        marker.bindPopup(`<b>${asset.name}</b><br/>${asset.description.substring(0, 100)}...`);
        marker.on('click', () => onMarkerClick(asset));
      }
    });
  }, [map, assets]);

  return <div ref={mapRef} style={{ height: '500px', width: '100%' }} />;
}
