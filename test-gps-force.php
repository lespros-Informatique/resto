<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test GPS Force - Solution Finale Anti-Abidjan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" rel="stylesheet" />
    <style>
        #gps-map {
            height: 400px;
            border-radius: 10px;
            border: 2px solid #28a745;
        }
        .gps-validation {
            font-family: 'Courier New', monospace;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        .gps-valid {
            border-left: 4px solid #28a745;
            background-color: #f8fff9;
        }
        .gps-suspect {
            border-left: 4px solid #ffc107;
            background-color: #fffbf0;
        }
        .gps-invalid {
            border-left: 4px solid #dc3545;
            background-color: #fff5f5;
        }
        .zone-indicator {
            padding: 10px;
            border-radius: 8px;
            margin: 5px 0;
            font-weight: bold;
        }
        .zone-abidjan {
            background-color: #fff5f5;
            border: 2px solid #dc3545;
            color: #721c24;
        }
        .zone-bouake {
            background-color: #f8fff9;
            border: 2px solid #28a745;
            color: #155724;
        }
        .zone-unknown {
            background-color: #fffbf0;
            border: 2px solid #ffc107;
            color: #856404;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">
                        <i class="fas fa-shield-alt"></i> GPS Force - Test de Validation
                    </h3>
                </div>
                <div class="card-body">
                    
                    <!-- GPS Status -->
                    <div class="alert alert-info" id="gps-status">
                        <i class="fas fa-spinner fa-spin"></i> Initialisation GPS Force...
                    </div>

                    <!-- Validation Results -->
                    <div id="validation-results" style="display: none;">
                        <div class="gps-validation" id="validation-detail"></div>
                        <div id="zone-detection"></div>
                    </div>

                    <!-- Test Order Button -->
                    <div class="text-center mt-4">
                        <button class="btn btn-success btn-lg" onclick="testOrderWithGPSForce()" id="testOrderBtn">
                            <i class="fas fa-shopping-cart"></i> Tester Commande avec GPS Force
                        </button>
                    </div>

                    <!-- Order Test Result -->
                    <div id="order-test-result" style="display: none;">
                        <h5><i class="fas fa-check-circle text-success"></i> Test de Commande GPS Force</h5>
                        <div class="alert alert-success">
                            <strong>GPS Force validé !</strong><br>
                            La commande peut être créée avec ces coordonnées GPS validées.
                        </div>
                        <div class="gps-validation gps-valid" id="test-order-data"></div>
                    </div>

                    <!-- Warning Display -->
                    <div id="warning-display" style="display: none;">
                        <h5><i class="fas fa-exclamation-triangle text-warning"></i> Alerte GPS Force</h5>
                        <div class="alert alert-warning" id="warning-message"></div>
                    </div>

                </div>
            </div>

            <!-- Carte GPS -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-map"></i> Carte GPS Force</h5>
                </div>
                <div class="card-body">
                    <div id="gps-map"></div>
                    <div class="mt-3">
                        <h6><i class="fas fa-info-circle"></i> Zones de Détection</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="zone-indicator zone-abidjan">
                                    <i class="fas fa-exclamation-triangle"></i> Zone Abidjan<br>
                                    <small>Lat: 5.35°N, Lng: 4.00°W</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="zone-indicator zone-bouake">
                                    <i class="fas fa-check-circle"></i> Zone Bouaké<br>
                                    <small>Lat: 7.68°N, Lng: 5.03°W</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="zone-indicator zone-unknown">
                                    <i class="fas fa-question-circle"></i> Autres Zones<br>
                                    <small>Validation requise</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Instructions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-info-circle"></i> Comment GPS Force Résout le Problème</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-bug text-danger"></i> Problème Initial</h6>
                            <ul>
                                <li>Commande à Bouaké</li>
                                <li>GPS enregistre Abidjan (5.3536000, -4.0012000)</li>
                                <li>Distance: ~300 km d'écart</li>
                                <li>Livraison impossible</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-shield-alt text-success"></i> Solution GPS Force</h6>
                            <ul>
                                <li>Récupération GPS automatique</li>
                                <li>Validation position en temps réel</li>
                                <li>Détection zones suspectes</li>
                                <li>Bloque commandes GPS invalides</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- GPS Force Script -->
<script src="assets/js/gps-force.js"></script>
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script>
let gpsMap;
let markers = [];

// Zones de référence
const ZONES = {
    abidjan: { lat: 5.3599, lng: -4.0083, radius: 50 }, // 50km rayon
    bouake: { lat: 7.6800, lng: -5.0300, radius: 30 }   // 30km rayon
};

// Initialiser la carte
function initGPSMap() {
    gpsMap = L.map('gps-map').setView([6.5, -4.5], 7);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(gpsMap);
    
    // Ajouter cercles de zones
    L.circle([ZONES.abidjan.lat, ZONES.abidjan.lng], {
        color: '#dc3545',
        fillColor: '#dc3545',
        fillOpacity: 0.1,
        radius: ZONES.abidjan.radius * 1000
    }).addTo(gpsMap).bindPopup('Zone Abidjan - À vérifier si suspecte');
    
    L.circle([ZONES.bouake.lat, ZONES.bouake.lng], {
        color: '#28a745',
        fillColor: '#28a745',
        fillOpacity: 0.1,
        radius: ZONES.bouake.radius * 1000
    }).addTo(gpsMap).bindPopup('Zone Bouaké - Position normale');
}

// Afficher résultats validation GPS
function showValidationResults(position) {
    const results = document.getElementById('validation-results');
    const detail = document.getElementById('validation-detail');
    const zoneDetection = document.getElementById('zone-detection');
    
    const lat = position.coords.latitude;
    const lng = position.coords.longitude;
    const accuracy = Math.round(position.coords.accuracy);
    
    // Déterminer la zone
    const distanceToAbidjan = calculateDistance(lat, lng, ZONES.abidjan.lat, ZONES.abidjan.lng);
    const distanceToBouake = calculateDistance(lat, lng, ZONES.bouake.lat, ZONES.bouake.lng);
    
    let validationClass = 'gps-valid';
    let zoneClass = 'zone-bouake';
    let zoneMessage = '';
    let isValid = true;
    
    if (distanceToAbidjan < ZONES.abidjan.radius) {
        validationClass = 'gps-suspect';
        zoneClass = 'zone-abidjan';
        zoneMessage = `<div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> <strong>ATTENTION:</strong> Position proche d'Abidjan (${distanceToAbidjan.toFixed(1)} km)
        </div>`;
        isValid = false;
    } else if (distanceToBouake < ZONES.bouake.radius) {
        validationClass = 'gps-valid';
        zoneClass = 'zone-bouake';
        zoneMessage = `<div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <strong>OK:</strong> Position dans zone Bouaké (${distanceToBouake.toFixed(1)} km)
        </div>`;
    } else {
        validationClass = 'gps-suspect';
        zoneClass = 'zone-unknown';
        zoneMessage = `<div class="alert alert-info">
            <i class="fas fa-info-circle"></i> <strong>INCONNU:</strong> Position non classifiée - Distance Abidjan: ${distanceToAbidjan.toFixed(1)} km, Distance Bouaké: ${distanceToBouake.toFixed(1)} km
        </div>`;
    }
    
    // Détail de validation
    detail.className = `gps-validation ${validationClass}`;
    detail.innerHTML = `
        <h6><i class="fas fa-crosshairs"></i> Validation GPS Force</h6>
        <strong>Latitude:</strong> ${lat.toFixed(6)}°<br>
        <strong>Longitude:</strong> ${lng.toFixed(6)}°<br>
        <strong>Précision:</strong> ±${accuracy}m<br>
        <strong>Validation:</strong> ${isValid ? '✅ VALIDE' : '⚠️ SUSPECT'}
    `;
    
    // Zone de détection
    zoneDetection.innerHTML = `
        <h6><i class="fas fa-map-marker-alt"></i> Détection de Zone</h6>
        ${zoneMessage}
        <div class="zone-indicator ${zoneClass}">
            ${isValid ? '✅ Position Acceptée' : '⚠️ Vérification Requise'}
        </div>
    `;
    
    results.style.display = 'block';
    
    // Ajouter marqueur sur la carte
    addPositionMarker(position, isValid);
}

// Ajouter marqueur position
function addPositionMarker(position, isValid) {
    const lat = position.coords.latitude;
    const lng = position.coords.longitude;
    
    // Supprimer anciens marqueurs
    markers.forEach(marker => gpsMap.removeLayer(marker));
    markers = [];
    
    const marker = L.marker([lat, lng], {
        icon: L.icon({
            iconUrl: isValid ? 
                'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png' :
                'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-yellow.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(gpsMap).bindPopup(`
        <strong>Position GPS Force</strong><br>
        Lat: ${lat.toFixed(6)}<br>
        Lng: ${lng.toFixed(6)}<br>
        Statut: ${isValid ? 'Valide' : 'Suspect'}
    `).openPopup();
    
    markers.push(marker);
    gpsMap.setView([lat, lng], 12);
}

// Tester commande avec GPS Force
function testOrderWithGPSForce() {
    if (!window.gpsForce) {
        alert('GPS Force non initialisé');
        return;
    }
    
    const coords = window.gpsForce.getCoordinatesForOrder();
    
    if (coords.client_latitude && coords.client_longitude) {
        // Succès
        document.getElementById('order-test-result').style.display = 'block';
        document.getElementById('test-order-data').innerHTML = `
            <strong>Commande validée avec GPS Force:</strong><br>
            client_latitude: ${coords.client_latitude}<br>
            client_longitude: ${coords.client_longitude}<br>
            <br><strong>✅ Prêt pour création commande sans erreur !</strong>
        `;
        
        setTimeout(() => {
            document.getElementById('order-test-result').style.display = 'none';
        }, 8000);
        
    } else {
        // Échec
        document.getElementById('warning-display').style.display = 'block';
        document.getElementById('warning-message').innerHTML = `
            <strong>Échec validation GPS Force:</strong><br>
            ${coords.error || 'Coordonnées invalides'}<br>
            <br>La commande est BLOQUÉE pour éviter les coordonnées incorrectes.
        `;
        
        setTimeout(() => {
            document.getElementById('warning-display').style.display = 'none';
        }, 8000);
    }
}

// Calculer distance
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

// Initialisation
document.addEventListener('DOMContentLoaded', async function() {
    console.log('🚀 Initialisation test GPS Force...');
    
    // Initialiser carte
    initGPSMap();
    
    // Attendre GPS Force
    setTimeout(async () => {
        try {
            const coords = window.gpsForce.getCurrentPosition();
            if (coords) {
                console.log('✅ GPS Force prêt:', coords);
                showValidationResults({ coords: coords });
            }
        } catch (error) {
            console.error('❌ GPS Force error:', error);
        }
    }, 2000);
});

navigator.geolocation.getCurrentPosition(
    (position) => {
        const lat = position.coords.latitude;
        const lng = position.coords.longitude;
        console.log("Latitude :", lat);
        console.log("Longitude :", lng);

        // Tu peux envoyer au backend
        fetch("save-position.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                latitude: lat,
                longitude: lng
            })
        });
    },
    (error) => {
        console.log("Erreur :", error);
    }
);

</script>

</body>
</html>