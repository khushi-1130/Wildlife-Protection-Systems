<?php
include('config.php');

// Handle form submission for forest crime reports
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['report_crime'])) {
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO forest_crimes (crime_type, location, description, reported_by) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $_POST['crime_type'],
        $_POST['location'],
        $_POST['description'],
        $_POST['reported_by']
    ]);
}

// Fetch all crime reports
$conn = getConnection();
$stmt = $conn->query("SELECT * FROM forest_crimes ORDER BY created_at DESC");
$crime_reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

/**
 * Karnataka Wildlife Conservation Interactive Map
 */

// Database of Karnataka wildlife locations and conservation points of interest
$locations = [
    [
        'id' => 1,
        'name' => 'Nagarhole National Park',
        'lat' => 12.0307,
        'lng' => 76.1095,
        'type' => 'forest',
        'description' => 'Rich biodiversity with diverse mammals and birds',
        'timings' => '6:30 AM - 5:30 PM',
        'animal_count' => '1,200+ species',
        'tiger_population' => 72,
        'elephant_population' => 850,
        'conservation_status' => 'Protected',
        'alerts' => null
    ],
    [
        'id' => 2,
        'name' => 'Bandipur National Park',
        'lat' => 11.6701,
        'lng' => 76.6318, 
        'type' => 'wildlife',
        'description' => 'Known for tigers, elephants and diverse wildlife',
        'timings' => '7:00 AM - 5:00 PM',
        'animal_count' => '900+ species',
        'tiger_population' => 126,
        'elephant_population' => 1470,
        'conservation_status' => 'Tiger Reserve',
        'alerts' => 'Animal crossing alerts active'
    ],
    [
        'id' => 3,
        'name' => 'Bhadra Wildlife Sanctuary',
        'lat' => 13.7278, 
        'lng' => 75.6953,
        'type' => 'wildlife',
        'description' => 'Home to diverse wildlife including tigers and elephants',
        'timings' => '6:00 AM - 6:00 PM',
        'animal_count' => '700+ species',
        'tiger_population' => 33,
        'elephant_population' => 452,
        'conservation_status' => 'Wildlife Sanctuary',
        'alerts' => null
    ],
    [
        'id' => 4,
        'name' => 'BR Hills (Biligiriranga Hills)',
        'lat' => 12.0019,
        'lng' => 77.1624,
        'type' => 'forest',
        'description' => 'Biodiversity hotspot connecting Eastern and Western Ghats',
        'best_time' => 'October to May',
        'animal_count' => '800+ species',
        'tiger_population' => 14,
        'elephant_population' => 150,
        'conservation_status' => 'Tiger Reserve',
        'alerts' => null
    ],
    [
        'id' => 5,
        'name' => 'Kudremukh National Park',
        'lat' => 13.1856,
        'lng' => 75.2538,
        'type' => 'forest',
        'description' => 'Western Ghats biodiversity hotspot with unique shola forests',
        'timings' => '8:00 AM - 5:00 PM',
        'animal_count' => '650+ species',
        'tiger_population' => 7,
        'elephant_population' => 45,
        'conservation_status' => 'Protected',
        'alerts' => 'Conservation area'
    ],
    [
        'id' => 6,
        'name' => 'Active Poaching Alert',
        'lat' => 12.3507,
        'lng' => 76.4095,
        'type' => 'alert',
        'description' => 'Suspected poaching activity reported',
        'status' => 'Forest officers deployed',
        'reported_on' => date('Y-m-d H:i:s', strtotime('-5 hours')),
        'alerts' => 'Active threat'
    ],
    [
        'id' => 7,
        'name' => 'Forest Fire Alert',
        'lat' => 14.2507,
        'lng' => 76.0095,
        'type' => 'alert',
        'description' => 'Active forest fire reported',
        'status' => 'Emergency response deployed',
        'reported_on' => date('Y-m-d H:i:s', strtotime('-3 hours')),
        'alerts' => 'Active fire'
    ],
    [
        'id' => 8,
        'name' => 'Dandeli Wildlife Sanctuary',
        'lat' => 15.2833,
        'lng' => 74.6167,
        'type' => 'wildlife',
        'description' => 'Known for rich biodiversity including black panthers and elephants',
        'timings' => '6:00 AM - 6:00 PM',
        'animal_count' => '800+ species',
        'tiger_population' => 20,
        'elephant_population' => 300,
        'conservation_status' => 'Wildlife Sanctuary',
        'alerts' => null
    ],
    [
        'id' => 9,
        'name' => 'Anshi National Park',
        'lat' => 14.9167,
        'lng' => 74.4667,
        'type' => 'forest',
        'description' => 'Dense forests with diverse flora and fauna',
        'timings' => '7:00 AM - 5:00 PM',
        'animal_count' => '600+ species',
        'tiger_population' => 15,
        'elephant_population' => 200,
        'conservation_status' => 'Protected Area',
        'alerts' => null
    ],
    [
        'id' => 10,
        'name' => 'Daroji Sloth Bear Sanctuary',
        'lat' => 15.1333,
        'lng' => 76.9167,
        'type' => 'wildlife',
        'description' => 'Famous for sloth bear conservation',
        'timings' => '6:30 AM - 5:30 PM',
        'animal_count' => '400+ species',
        'tiger_population' => 0,
        'elephant_population' => 50,
        'conservation_status' => 'Sanctuary',
        'alerts' => null
    ],
    [
        'id' => 11,
        'name' => 'Biligiri Rangaswamy Temple Wildlife Sanctuary',
        'lat' => 12.9833,
        'lng' => 77.0833,
        'type' => 'wildlife',
        'description' => 'Rich in biodiversity with elephants and tigers',
        'timings' => '6:00 AM - 6:00 PM',
        'animal_count' => '700+ species',
        'tiger_population' => 25,
        'elephant_population' => 400,
        'conservation_status' => 'Wildlife Sanctuary',
        'alerts' => null
    ],
    [
        'id' => 12,
        'name' => 'Kudremukh Forest Fire Alert',
        'lat' => 13.2,
        'lng' => 75.3,
        'type' => 'alert',
        'description' => 'Active forest fire reported in Kudremukh region',
        'status' => 'Emergency response ongoing',
        'reported_on' => date('Y-m-d H:i:s'),
        'alerts' => 'Active fire'
    ],
    [
        'id' => 13,
        'name' => 'Kabini Wildlife Sanctuary',
        'lat' => 11.9,
        'lng' => 76.6,
        'type' => 'wildlife',
        'description' => 'Known for rich elephant and tiger population',
        'timings' => '6:00 AM - 6:00 PM',
        'animal_count' => '900+ species',
        'tiger_population' => 40,
        'elephant_population' => 600,
        'conservation_status' => 'Wildlife Sanctuary',
        'alerts' => null
    ],
    [
        'id' => 14,
        'name' => 'Nagarahole Forest Alert',
        'lat' => 12.1,
        'lng' => 76.1,
        'type' => 'alert',
        'description' => 'Poaching activity reported near Nagarahole',
        'status' => 'Forest officers deployed',
        'reported_on' => date('Y-m-d H:i:s'),
        'alerts' => 'Active threat'
    ],
    [
        'id' => 15,
        'name' => 'Someshwara Wildlife Sanctuary',
        'lat' => 13.3,
        'lng' => 74.8,
        'type' => 'wildlife',
        'description' => 'Home to diverse flora and fauna including tigers',
        'timings' => '7:00 AM - 5:00 PM',
        'animal_count' => '500+ species',
        'tiger_population' => 18,
        'elephant_population' => 120,
        'conservation_status' => 'Wildlife Sanctuary',
        'alerts' => null
    ],
    [
        'id' => 16,
        'name' => 'Kudremukh Illegal Logging Alert',
        'lat' => 13.18,
        'lng' => 75.25,
        'type' => 'alert',
        'description' => 'Illegal logging activity detected',
        'status' => 'Investigation ongoing',
        'reported_on' => date('Y-m-d H:i:s'),
        'alerts' => 'Active investigation'
    ]
];

// Check if this is an AJAX request for location details
if (isset($_GET['get_location']) && is_numeric($_GET['get_location'])) {
    $location_id = (int)$_GET['get_location'];
    $location = null;
    
    foreach ($locations as $loc) {
        if ($loc['id'] == $location_id) {
            $location = $loc;
            break;
        }
    }
    
    header('Content-Type: application/json');
    if ($location) {
        echo json_encode($location);
    } else {
        echo json_encode(['error' => 'Location not found']);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karnataka Wildlife Conservation</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        .card {
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
        }
        
        #info-panel {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .legend-item {
            margin: 5px 0;
            display: flex;
            align-items: center;
        }
        
        .legend-color {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            margin-right: 10px;
        }
        
        .forest {
            background-color: #4CAF50;
        }
        
        .wildlife {
            background-color: #FF9800;
        }
        
        .alert {
            background-color: #f44336;
        }
        
        #map {
            min-height: 500px;
            width: 100%;
            z-index: 1;
            border: 1px solid #ddd;
        }
        
        .leaflet-control-container .leaflet-top,
        .leaflet-control-container .leaflet-bottom {
            z-index: 999;
        }
        
        .custom-div-icon {
            background: transparent;
            border: none;
        }
        
        @media not all and (min-resolution:.001dpcm) { 
            @supports (-webkit-appearance:none) {
                #map {
                    height: 500px !important;
                    width: 100% !important;
                }
            }
        }
    </style>
</head>
<body class="bg-gradient-to-r from-green-600 to-green-900 min-h-screen">
    <?php include('navbar.php'); ?>
    
    <!-- Modal for Forest Crime Reports -->
    <div id="crimeReportModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="bg-white p-8 max-w-4xl mx-auto mt-20 rounded-lg max-h-[80vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-green-800">Forest Crime Reports</h2>
                <button onclick="toggleCrimeModal()" class="text-gray-600 hover:text-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Report Crime Form -->
            <form method="POST" class="mb-8 bg-green-50 p-6 rounded-lg">
                <h3 class="text-xl font-semibold mb-4 text-green-800">Submit New Report</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Crime Type</label>
                        <select name="crime_type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                            <option value="poaching">Poaching</option>
                            <option value="illegal_logging">Illegal Logging</option>
                            <option value="encroachment">Encroachment</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Location</label>
                        <input type="text" name="location" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" required rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200"></textarea>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700">Reported By</label>
                    <input type="text" name="reported_by" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                </div>
                <button type="submit" name="report_crime" class="mt-4 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                    Submit Report
                </button>
            </form>

            <!-- Existing Reports -->
            <div class="space-y-4">
                <h3 class="text-xl font-semibold mb-4 text-green-800">Recent Reports</h3>
                <?php foreach($crime_reports as $report): ?>
                    <div class="bg-white shadow rounded-lg p-6 border-l-4 border-green-600">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-800">
                                    <?= htmlspecialchars(ucfirst($report['crime_type'])) ?>
                                </h4>
                                <p class="text-sm text-gray-500">
                                    Reported by: <?= htmlspecialchars($report['reported_by']) ?>
                                </p>
                            </div>
                            <span class="px-2 py-1 text-sm rounded-full <?php 
                                echo match($report['status']) {
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'investigating' => 'bg-blue-100 text-blue-800',
                                    'resolved' => 'bg-green-100 text-green-800',
                                    default => 'bg-gray-100 text-gray-800'
                                };
                            ?>">
                                <?= ucfirst($report['status']) ?>
                            </span>
                        </div>
                        <p class="mt-2 text-gray-600"><?= htmlspecialchars($report['description']) ?></p>
                        <div class="mt-2 text-sm text-gray-500">
                            Location: <?= htmlspecialchars($report['location']) ?>
                        </div>
                        <div class="mt-1 text-sm text-gray-500">
                            Reported: <?= date('F j, Y, g:i a', strtotime($report['created_at'])) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="relative">
        <div class="absolute inset-0 bg-white bg-opacity-0 z-10"></div>

        <div class="relative z-20 px-6 py-16 text-center text-white">
            <h1 class="text-5xl font-bold mb-4">Karnataka Wildlife Conservation</h1>
            <p class="text-xl mb-6">Track conservation efforts and protect endangered species across Karnataka</p>

            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Card 1: Forest Cover Change -->
                <div class="card bg-white shadow-lg rounded-lg p-6 hover:shadow-2xl">
                    <h2 class="text-2xl font-semibold text-green-800 mb-4">Forest Cover Change</h2>
                    <div class="mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Afforestation</span>
                            <span class="text-green-600 font-bold">+1240ha</span>
                        </div>
                        <div class="w-full bg-green-100 rounded-full h-3">
                            <div class="bg-green-500 h-3 rounded-full" style="width: 75%;"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Deforestation</span>
                            <span class="text-red-600 font-bold">-860ha</span>
                        </div>
                        <div class="w-full bg-red-100 rounded-full h-3">
                            <div class="bg-red-500 h-3 rounded-full" style="width: 45%;"></div>
                        </div>
                    </div>
                    <a href="https://www.globalforestwatch.org/dashboards/country/IND/16/" target="_blank" rel="noopener noreferrer" class="text-green-600 mt-4 hover:text-green-700 font-medium inline-block">View Detailed Report →</a>
                </div>

                <!-- Card 2: Animal Population -->
                <div class="card bg-white shadow-lg rounded-lg p-6 hover:shadow-2xl">
                    <h2 class="text-2xl font-semibold text-green-800 mb-4">Animal Population</h2>
                    <div class="grid grid-cols-2 gap-8">
                        <!-- Tiger -->
                        <div class="text-center">
                            <div class="w-32 h-32 bg-green-500 rounded-full mx-auto mb-4"></div>
                            <h3 class="font-semibold">Tiger</h3>
                            <div class="text-3xl font-bold text-green-800 mb-1">524</div>
                            <div class="text-green-600">↑ 7%</div>
                        </div>
                        <!-- Elephant -->
                        <div class="text-center">
                            <div class="w-32 h-32 bg-green-500 rounded-full mx-auto mb-4"></div>
                            <h3 class="font-semibold">Elephant</h3>
                            <div class="text-3xl font-bold text-green-800 mb-1">6,049</div>
                            <div class="text-green-600">↑ 5%</div>
                        </div>
                    </div>
                    <a href="https://www.indiastat.com/karnataka-state/data/forest-and-wildlife" target="_blank" rel="noopener noreferrer" class="text-green-600 mt-6 hover:text-green-700 font-medium inline-block">View All Wildlife Data →</a>
                </div>
            </div>
        </div>

        <!-- Forest Crime Reports -->
        <div class="relative z-20 max-w-7xl mx-auto px-6 py-16 bg-white shadow-xl rounded-lg mb-12">
            <h2 class="text-2xl font-semibold text-green-800 mb-6">Forest Crime Reports</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-red-100 p-6 rounded-lg shadow-lg">
                    <h3 class="font-semibold text-gray-800 mb-4">Poaching</h3>
                    <div class="w-full bg-red-300 rounded-full h-3">
                        <div class="bg-red-500 h-3 rounded-full" style="width: 60%;"></div>
                    </div>
                    <span class="text-red-600 font-semibold">24 cases</span>
                </div>
                <div class="bg-green-100 p-6 rounded-lg shadow-lg">
                    <h3 class="font-semibold text-gray-800 mb-4">Illegal Logging</h3>
                    <div class="w-full bg-green-300 rounded-full h-3">
                        <div class="bg-green-500 h-3 rounded-full" style="width: 80%;"></div>
                    </div>
                    <span class="text-green-600 font-semibold">32 cases</span>
                </div>
                <div class="bg-yellow-100 p-6 rounded-lg shadow-lg">
                    <h3 class="font-semibold text-gray-800 mb-4">Encroachment</h3>
                    <div class="w-full bg-yellow-300 rounded-full h-3">
                        <div class="bg-yellow-500 h-3 rounded-full" style="width: 45%;"></div>
                    </div>
                    <span class="text-yellow-600 font-semibold">18 cases</span>
                </div>
            </div>
            <button class="w-full bg-red-600 text-white py-3 px-4 rounded-md hover:bg-red-700 transition-colors mt-8">Report Forest Crime</button>
        </div>

        <!-- Enhanced Map Section with Interactive Karnataka Wildlife Map -->
        <div class="relative z-20 bg-white shadow-lg rounded-lg p-6 max-w-7xl mx-auto mb-12">
            <h2 class="text-2xl font-semibold text-green-800 mb-6">Karnataka Wildlife Conservation Map</h2>
            <p class="text-gray-600 mb-4">Click on any marker to view detailed information about wildlife conservation areas and alerts</p>
            
            <div class="flex flex-col lg:flex-row">
                <div id="map" style="height: 600px; width: 100%; min-height: 400px;"></div>
                
                <div id="info-panel" class="bg-gray-50 p-4 mt-4 lg:mt-0 lg:ml-4 lg:w-80 rounded shadow-md hidden">
                    <div class="flex justify-between items-center mb-4">
                        <h3 id="location-name" class="text-xl font-semibold text-green-800"></h3>
                        <button id="close-panel" class="bg-red-500 text-white w-8 h-8 rounded-full hover:bg-red-600">×</button>
                    </div>
                    <div id="location-details"></div>
                </div>
            </div>
            
            <div class="mt-4 p-3 bg-gray-50 rounded shadow-sm">
                <h4 class="font-semibold text-gray-700 mb-2">Map Legend</h4>
                <div class="grid grid-cols-3 gap-2">
                    <div class="legend-item"><div class="legend-color forest"></div> Forest Area</div>
                    <div class="legend-item"><div class="legend-color wildlife"></div> Wildlife Sanctuary</div>
                    <div class="legend-item"><div class="legend-color alert"></div> Alert</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mapContainer = document.getElementById('map');
            if (!mapContainer) {
                console.error('Map container not found!');
                return;
            }
            
            if (getComputedStyle(mapContainer).height === '0px') {
                console.warn('Map container has no height, setting default height');
                mapContainer.style.height = '500px';
            }

            try {
                console.log('Initializing map...');
                
                const map = L.map('map', {
                    center: [14.2, 76.5],
                    zoom: 7,
                    zoomControl: true,
                    scrollWheelZoom: true
                });
                
                console.log('Map initialized, adding tile layer...');
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);
                
                console.log('Tile layer added');
                
                const karnatakaSimplified = {
                    "type": "Feature",
                    "properties": { "name": "Karnataka" },
                    "geometry": {
                        "type": "Polygon",
                        "coordinates": [[
                            [74.09, 17.17], [74.5, 15.8], [74.5, 14.1], 
                            [74.2, 12.9], [75.6, 11.6], [76.7, 12.0], 
                            [77.5, 13.2], [77.8, 14.8], [77.2, 16.2], 
                            [76.6, 17.2], [75.6, 17.8], [74.09, 17.17]
                        ]]
                    }
                };
                
                L.geoJSON(karnatakaSimplified, {
                    style: {
                        color: "#2E7D32",  // dark green border line
                        weight: 3,
                        opacity: 1,
                        fillColor: "#f44336",
                        fillOpacity: 0.4
                    }
                }).addTo(map);
                
                console.log('Karnataka boundary added');
                
                function getMarkerColor(type) {
                    switch(type) {
                        case 'forest': return '#4CAF50';
                        case 'wildlife': return '#FF9800';
                        case 'alert': return '#f44336';
                        default: return '#607D8B';
                    }
                }
                
                const locations = <?php echo json_encode($locations); ?>;
                console.log('Adding ' + locations.length + ' location markers');
                
                locations.forEach(location => {
                    const markerColor = getMarkerColor(location.type);
                    
                    const markerIcon = L.divIcon({
                        className: 'custom-div-icon',
                        html: `<div style="background-color: ${markerColor}; width: 12px; height: 12px; border-radius: 50%; border: 2px solid white;"></div>`,
                        iconSize: [15, 15],
                        iconAnchor: [7, 7]
                    });
                    
                    const marker = L.marker([location.lat, location.lng], {
                        icon: markerIcon
                    }).addTo(map);
                    
                    marker.bindTooltip(location.name);
                    
                    marker.on('click', function() {
                        showLocationInfo(location.id);
                    });
                });
                
                console.log('All markers added');
                
                function showLocationInfo(locationId) {
                    console.log('Fetching details for location ID: ' + locationId);
                    
                    fetch(`?get_location=${locationId}`)
                        .then(response => response.json())
                        .then(location => {
                            if (location.error) {
                                console.error('Error from server:', location.error);
                                alert(location.error);
                                return;
                            }
                            
                            console.log('Location data received:', location);
                            
                            document.getElementById('location-name').textContent = location.name;
                            
                            let detailsHtml = `<p class="text-gray-600 mb-4">${location.description}</p>`;
                            
                            let typeClass = '';
                            let typeName = '';
                            
                            switch(location.type) {
                                case 'forest':
                                    typeClass = 'bg-green-100 text-green-800 border-green-200';
                                    typeName = 'Forest Area';
                                    break;
                                case 'wildlife':
                                    typeClass = 'bg-orange-100 text-orange-800 border-orange-200';
                                    typeName = 'Wildlife Sanctuary';
                                    break;
                                case 'alert':
                                    typeClass = 'bg-red-100 text-red-800 border-red-200';
                                    typeName = 'Alert';
                                    break;
                                default:
                                    typeClass = 'bg-gray-100 text-gray-800 border-gray-200';
                                    typeName = 'Location';
                            }
                            
                            detailsHtml += `
                                <div class="${typeClass} border inline-block px-3 py-1 rounded-full text-sm font-semibold mb-4">
                                    ${typeName}
                                </div>
                            `;
                            
                            Object.keys(location).forEach(key => {
                                if (['id', 'name', 'lat', 'lng', 'type', 'description', 'alerts'].includes(key)) {
                                    return;
                                }
                                
                                const formattedKey = key.replace(/_/g, ' ')
                                                    .split(' ')
                                                    .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                                                    .join(' ');
                                
                                detailsHtml += `
                                    <div class="mb-2">
                                        <span class="text-gray-700 font-medium">${formattedKey}:</span>
                                        <span class="text-gray-900">${location[key]}</span>
                                    </div>
                                `;
                            });
                            
                            if (location.alerts) {
                                detailsHtml += `
                                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mt-4">
                                        <p class="font-bold">Alert</p>
                                        <p>${location.alerts}</p>
                                    </div>
                                `;
                            }
                            
                            if (location.type === 'alert') {
                                detailsHtml += `
                                    <button class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded mt-4">
                                        Respond to Alert
                                    </button>
                                `;
                            } else {
                                detailsHtml += `
                                    <div class="flex space-x-2 mt-4">
                                        <button class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2 px-3 rounded">
                                            View Details
                                        </button>
                                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-3 rounded">
                                            Conservation Data
                                        </button>
                                    </div>
                                `;
                            }
                            
                            document.getElementById('location-details').innerHTML = detailsHtml;
                            document.getElementById('info-panel').classList.remove('hidden');
                        })
                        .catch(error => {
                            console.error('Error fetching location data:', error);
                            alert('Failed to load location information.');
                        });
                }
                
                document.getElementById('close-panel').addEventListener('click', () => {
                    document.getElementById('info-panel').classList.add('hidden');
                });
                
                setTimeout(function() {
                    map.invalidateSize();
                    console.log('Map size invalidated to force refresh');
                }, 500);
                
            } catch (error) {
                console.error('Error initializing map:', error);
                mapContainer.innerHTML = '<div class="bg-red-100 p-4 rounded">Error loading map. Please check the console for details.</div>';
            }
        });

        function toggleCrimeModal() {
            const modal = document.getElementById('crimeReportModal');
            modal.classList.toggle('hidden');
        }

        document.querySelector('button.bg-red-600').addEventListener('click', toggleCrimeModal);
    </script>
</body>
</html>