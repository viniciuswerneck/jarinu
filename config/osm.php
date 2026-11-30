<?php

return [
    'endpoint' => env('OSM_OVERPASS_ENDPOINT', 'https://overpass-api.de/api/interpreter'),
    'timeout' => (int) env('OSM_OVERPASS_TIMEOUT', 30),
    'default_lat' => (float) env('OSM_JARINU_LAT', -23.1013),
    'default_lon' => (float) env('OSM_JARINU_LON', -46.7286),
    'default_radius' => (int) env('OSM_JARINU_RADIUS', 5000),
];
