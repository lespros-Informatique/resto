<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnostic GPS - Problème Bouaké vs Abidjan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" rel="stylesheet" />
    <style>
        #diagnostic-map {
            height: 400px;
            border-radius: 10px;
            border: 2px solid #dc3545;
        }
        .gps-result {
            font-family: 'Courier New', monospace;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            border-left: 4px solid #007bff;
        }
        .problem-detected {
            border-left-color: #dc3545;
            background-color: #fff5f5;
        }
        .solution-ready {
            border-left-color: #28a745;
            background-color: #f8fff9;
        }
        .coordinate-comparison {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        .coord-card {
            padding: 15px;
            border-radius: 8px;
            border: 2px solid #dee2e6;
        }
        .coord-card.current {
            border-color: #28a745;
            background-color: #f8fff9;
        }
        .coord-card.default {
            border-color: #dc3545;
            background-color: #fff5f5;
        }
        .distance-calculator {
            background-color: #e8f4fd;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h3 class="mb-0">
                        <i class="fas fa-exclamation-triangle"></i> Diagnostic GPS - Problème Bouaké vs Abidjan
                    </h3>
                </div>
                <div class="card-body">
                    
                    <!-- Problème identifié -->
                    <div class="alert alert-danger">
                        <h5><i class="fas fa-bug"></i> Problème Identifié</h5>
                        <p><strong>Commande passée à :</strong> Bouaké (centre Côte d'Ivoire)</p>
                        <p><strong>GPS enregistré :</strong> Abidjan (côte atlantique)</p>
                        <p><strong>Écart :</strong> ~300 km de distance !</p>
                    </div>

                    <!-- Test GPS Actuel -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-satellite-dish"></i> Test GPS Actuel</h5>
                        </div>
                        <div class="card-body">
                            <button class="btn btn-primary btn-lg" onclick="startGPSDiagnostic()" id="diagnosticBtn">
                                <i class="fas fa-search"></i> Lancer Diagnostic GPS Complet
                            </button>
                            
                            <div id="gps-results" style="display: none;">
                                <div class="gps-result" id="current-position-result"></div>
                                <div class="coordinate-comparison">
                                    <div class="coord-card current">
                                        <h6><i class="fas fa-map-marker-alt text-success"></i> Votre Position Actuelle</h6>
                                        <div id="current-coords"></div>
                                    </div>
                                    <div class="coord-card default">
                                        <h6><i class="fas fa-exclamation-triangle text-danger"></i> Coordonnées Problématiques</h6>
                                        <div id="problem-coords">
                                            <strong>Abidjan (incorrect):</strong><br>
                                            Lat: 5.3536000<br>
                                            Lng: -4.0012000
                                        </div>
                                    </div>
                                </div>
                                <div class="distance-calculator" id="distance-result"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Carte de Diagnostic -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-map"></i> Visualisation Cartographique</h5>
                        </div>
                        <div class="card-body">
                            <div id="diagnostic-map"></div>
                            
                            <div class="mt-3">
                                <h6><i class="fas fa-info-circle"></i> Légende</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <i class="fas fa-circle text-success"></i> Votre position GPS réelle<br>
                                        <i class="fas fa-circle text-primary"></i> Zone Bouaké attendue<br>
                                    </div>
                                    <div class="col-md-6">
                                        <i class="fas fa-circle text-danger"></i> Coordonnées Abidjan (problème)<br>
                                        <i class="fas fa-route"></i> Distance Bouaké ↔ Abidjan
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Solutions -->
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-tools"></i> Solutions GPS Automatiques
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fas fa-check-circle text-success"></i> Solution GPS Simple (Recommandée)</h6>
                                    <ul>
                                        <li>Récupération automatique GPS</li>
                                        <li>Aucune coordination par défaut</li>
                                        <li>Force la position réelle</li>
                                        <li>Gestion d'erreurs robuste</li>
                                    </ul>
                                    <a href="test-gps-simple.php" class="btn btn-success">
                                        <i class="fas fa-test-tube"></i> Tester GPS Simple
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fas fa-edit text-warning"></i> Correction Manuelle</h6>
                                    <ul>
                                        <li>Carte interactive</li>
                                        <li>Correction par clic</li>
                                        <li>Validation utilisateur</li>
                                        <li>Coordonnées précises</li>
                                    </ul>
                                    <a href="test-gps-carte-interactive.php" class="btn btn-warning">
                                        <i class="fas fa-map"></i> Carte Interactive
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script>
let diagnosticMap;
let markers = [];

// Coordonnées de référence
const PROBLEMATIC_COORDS = { lat: 5.3536000, lng: -4.0012000 }; // Abidjan (problème)
const BOUAKE_EXPECTED = { lat: 7.6800, lng: -5.0300 }; // Bouaké (attendu)

// Initialiser la carte
function initDiagnosticMap() {
    diagnosticMap = L.map('diagnostic-map').setView([6.5, -4.5], 7);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(diagnosticMap);
    
    // Ajouter marqueur Abidjan (problème)
    L.marker([PROBLEMATIC_COORDS.lat, PROBLEMATIC_COORDS.lng], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(diagnosticMap).bindPopup(`
        <strong>Abidjan (Problème)</strong><br>
        Coordonnées enregistrées incorrectement<br>
        <small>Lat: ${PROBLEMATIC_COORDS.lat}, Lng: ${PROBLEMATIC_COORDS.lng}</small>
    `);
    
    // Ajouter marqueur Bouaké (attendu)
    L.marker([BOUAKE_EXPECTED.lat, BOUAKE_EXPECTED.lng], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(diagnosticMap).bindPopup(`
        <strong>Bouaké (Attendu)</strong><br>
        Position réelle attendue<br>
        <small>Lat: ${BOUAKE_EXPECTED.lat}, Lng: ${BOUAKE_EXPECTED.lng}</small>
    `);
    
    // Ligne entre les deux points
    L.polyline([
        [PROBLEMATIC_COORDS.lat, PROBLEMATIC_COORDS.lng],
        [BOUAKE_EXPECTED.lat, BOUAKE_EXPECTED.lng]
    ], {
        color: 'red',
        weight: 3,
        opacity: 0.7,
        dashArray: '10, 10'
    }).addTo(diagnosticMap);
}

// Démarrer le diagnostic GPS
async function startGPSDiagnostic() {
    const btn = document.getElementById('diagnosticBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Diagnostic en cours...';
    
    try {
        // Tester géolocalisation
        const position = await getCurrentPosition();
        
        // Afficher résultats
        displayGPSResults(position);
        
        // Ajouter marqueur position actuelle
        addCurrentPositionMarker(position);
        
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check"></i> Diagnostic Terminé';
        
    } catch (error) {
        alert('Erreur GPS: ' + error.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-redo"></i> Réessayer';
    }
}

// Obtenir position actuelle
function getCurrentPosition() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
            reject(new Error('Géolocalisation non supportée'));
            return;
        }
        
        navigator.geolocation.getCurrentPosition(
            resolve,
            reject,
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 30000
            }
        );
    });
}

// Afficher résultats GPS
function displayGPSResults(position) {
    const results = document.getElementById('gps-results');
    const currentResult = document.getElementById('current-position-result');
    const currentCoords = document.getElementById('current-coords');
    const distanceResult = document.getElementById('distance-result');
    
    const currentLat = position.coords.latitude;
    const currentLng = position.coords.longitude;
    const accuracy = Math.round(position.coords.accuracy);
    
    // Résultat principal
    currentResult.className = 'gps-result solution-ready';
    currentResult.innerHTML = `
        <h6><i class="fas fa-check-circle text-success"></i> Position GPS Actuelle Détectée</h6>
        <strong>Latitude:</strong> ${currentLat.toFixed(6)}°<br>
        <strong>Longitude:</strong> ${currentLng.toFixed(6)}°<br>
        <strong>Précision:</strong> ±${accuracy}m<br>
        <strong>Timestamp:</strong> ${new Date(position.timestamp).toLocaleString('fr-FR')}
    `;
    
    // Coordonnées actuelles
    currentCoords.innerHTML = `
        <strong>Latitude:</strong> ${currentLat.toFixed(6)}°<br>
        <strong>Longitude:</strong> ${currentLng.toFixed(6)}°<br>
        <strong>Précision:</strong> ±${accuracy}m
    `;
    
    // Calculer distance avec Abidjan problématique
    const distanceToProblem = calculateDistance(
        currentLat, currentLng,
        PROBLEMATIC_COORDS.lat, PROBLEMATIC_COORDS.lng
    );
    
    // Calculer distance avec Bouaké attendu
    const distanceToBouake = calculateDistance(
        currentLat, currentLng,
        BOUAKE_EXPECTED.lat, BOUAKE_EXPECTED.lng
    );
    
    // Résultat distance
    let distanceMessage = '';
    let isCorrectLocation = false;
    
    if (distanceToProblem < 10) {
        distanceMessage = `<div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i> <strong>PROBLÈME CONFIRMÉ:</strong> 
            Votre position actuelle est très proche d'Abidjan (${distanceToProblem.toFixed(1)} km). 
            Si vous êtes à Bouaké, il y a un problème GPS.
        </div>`;
    } else if (distanceToBouake < 50) {
        distanceMessage = `<div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <strong>POSITION CORRECTE:</strong> 
            Votre position correspond à la zone Bouaké (${distanceToBouake.toFixed(1)} km).
        </div>`;
        isCorrectLocation = true;
    } else {
        distanceMessage = `<div class="alert alert-info">
            <i class="fas fa-info-circle"></i> <strong>POSITION INCONNUE:</strong> 
            Distance d'Abidjan: ${distanceToProblem.toFixed(1)} km, 
            Distance de Bouaké: ${distanceToBouake.toFixed(1)} km.
        </div>`;
    }
    
    distanceResult.innerHTML = `
        <h6><i class="fas fa-route"></i> Analyse de Distance</h6>
        ${distanceMessage}
        <div class="mt-2">
            <strong>Distance vers Abidjan (problématique):</strong> ${distanceToProblem.toFixed(1)} km<br>
            <strong>Distance vers Bouaké (attendue):</strong> ${distanceToBouake.toFixed(1)} km
        </div>
    `;
    
    results.style.display = 'block';
}

// Ajouter marqueur position actuelle
function addCurrentPositionMarker(position) {
    const lat = position.coords.latitude;
    const lng = position.coords.longitude;
    
    const marker = L.marker([lat, lng], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(diagnosticMap).bindPopup(`
        <strong>Votre Position Actuelle</strong><br>
        Lat: ${lat.toFixed(6)}<br>
        Lng: ${lng.toFixed(6)}<br>
        <small>${new Date().toLocaleString('fr-FR')}</small>
    `);
    
    markers.push(marker);
    
    // Centrer la carte sur la position actuelle
    diagnosticMap.setView([lat, lng], 10);
}

// Calculer distance (formule de Haversine)
function calculateDistance(lat1, lng1, lat2, lng2) {
    const R = 6371; // Rayon de la Terre en km
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
              Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
              Math.sin(dLng/2) * Math.sin(dLng/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c;
}

// Initialiser au chargement
document.addEventListener('DOMContentLoaded', function() {
    initDiagnosticMap();
});
</script>

</body>
</html>