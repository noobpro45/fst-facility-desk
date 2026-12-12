<?php

return [
    'title' => 'Campus Facility Map',
    'subtitle' => 'Spatial directory of Faculty of Science and Technology — UIN Syarif Hidayatullah Jakarta buildings and rooms with live active report counts.',

    'mode_js_api' => 'Google Maps JS API Active',
    'mode_embed_fallback' => 'Coordinate Embed Map Mode',

    'summary' => [
        'total_locations' => 'Mapped rooms',
        'buildings' => 'Campus buildings',
        'locations_with_active' => 'Rooms with active issues',
        'active_reports' => 'Total active reports',
    ],

    'filters' => [
        'search_placeholder' => 'Search room code, room name, or building...',
        'all_buildings' => 'All Buildings',
        'only_active' => 'Active issues only',
        'reset' => 'Reset filters',
    ],

    'directory' => [
        'heading' => 'Building & Room Spatial Directory',
        'active' => ':count active reports',
        'active_short' => 'active',
        'clear' => '0 active',
        'total_reports' => ':count total reports',
        'no_coordinates' => 'Coordinates not set',
        'empty' => 'No facility locations match your current filter.',
    ],

    'viewport' => [
        'selected_point' => 'Selected Facility Point',
        'coordinates' => 'GPS Coordinates',
        'active_issues' => 'Active Reports in This Room',
        'my_active_issues' => 'Your Active Reports in This Room',
        'no_active_issues' => 'No active facility damage reports in this room.',
        'open_external' => 'Open in Google Maps',
        'filter_reports' => 'View Building Reports',
        'report_here' => 'Report Issue Here',
        'no_coordinates_title' => 'Location coordinates unavailable',
        'no_coordinates_hint' => 'An Administrator can add latitude and longitude coordinates in Master Locations.',
    ],
];
