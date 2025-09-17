
var map = L.map('map').setView([47.0707, 15.4395], 13);

// Füge einen Karten-Layer hinzu (OpenStreetMap)
L.tileLayer("http://10.13.2.183/open_street_maps_tiles_server/tile_downloader/main.php?z={z}&x={x}&y={y}", {
}).addTo(map);
