<!DOCTYPE html>
<html>
<head>
    <title>🗺️ GPS avec Carte Interactive - Solution Finale</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .step {
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }
        .step.success {
            border-left-color: #28a745;
            background-color: #d4edda;
        }
        .step.error {
            border-left-color: #dc3545;
            background-color: #f8d7da;
        }
        .step.warning {
            border-left-color: #ffc107;
            background-color: #fff3cd;
        }
        #map {
            height: 400px;
            width: 100%;
            border-radius: 8px;
            border: 2px solid #007bff;
        }
        .coordinate-display {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <h1>🗺️ GPS avec Carte Interactive - Solution Finale</h1>
    <p class="lead">Visualisez et corrigez votre position GPS directement sur la carte</p>
    
    <div class="alert alert-info">
        <h5>🎯 Système GPS avec Carte</h5>
        <p>Cette solution permet de <strong>visualiser</strong> votre position GPS actuelle et de <strong>cliquer</strong> sur la carte pour corriger si nécessaire.</p>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>📍 Récupération et Correction GPS</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Adresse de livraison (pour référence) :</label>
                        <input type="text" class="form-control" id="adresseLivraison" placeholder="Ex: Bouaké, Quartier...">
                    </div>
                    
                    <button class="btn btn-primary" onclick="getGPSAndShowMap()" id="gpsBtn">
                        📍 GPS + Carte Interactive
                    </button>
                    
                    <button class="btn btn-success" onclick="saveCorrectedGPS()" id="saveBtn" disabled>
                        💾 Sauvegarder Coordonnées
                    </button>
                    
                    <div id="gpsStatus" class="mt-3"></div>
                    
                    <div class="coordinate-display" id="coordinates" style="display: none;">
                        <h6>📊 Coordonnées Actuelles :</h6>
                        <div id="coordDetails"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>🗺️ Carte Interactive</h5>
                </div>
                <div class="card-body">
                    <p><strong>Instructions :</strong></p>
                    <ul>
                        <li>La carte affichera votre position GPS</li>
                        <li><strong>Cliquez</strong> sur la carte pour corriger la position</li>
                        <li>Le marqueur rouge = votre position GPS</li>
                        <li>Le marqueur bleu = position corrigée</li>
                    </ul>
                    <div id="map"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-4">
        <h3>📊 Log GPS avec Carte</h3>
        <div id="debugLog" style="background: #f8f9fa; padding: 10px; border-radius: 4px; font-family: monospace; max-height: 300px; overflow-y: auto;">
            <div class="text-muted">Prêt pour le GPS avec carte...</div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Variables globales
let map;
let gpsMarker;
let correctedMarker;
let gpsData = {latitude: null, longitude: null, timestamp: null};
let correctedData = {latitude: null, longitude: null, timestamp: null};

// Fonction de logging
function log(message, type = 'info') {
    const timestamp = new Date().toLocaleTimeString();
    const logDiv = document.getElementById("debugLog");
    const color = type === 'error' ? 'danger' : type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'dark';
    
    logDiv.innerHTML += `<div class="text-${color}">[${timestamp}] ${message}</div>`;
    logDiv.scrollTop = logDiv.scrollHeight;
    console.log(`[${timestamp}] ${message}`);
}

// Fonction pour mettre à jour le statut
function updateStatus(message, type = 'info') {
    const div = document.getElementById("gpsStatus");
    div.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
}

// Initialiser la carte
function initMap() {
    // Par défaut, centre sur Abidjan
    map = L.map('map').setView([5.3599, -4.0083], 8);
    
    // Ajouter les tuiles de la carte
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    log("🗺️ Carte initialisée (centrée sur Abidjan par défaut)", 'info');
}

// Obtenir GPS et afficher sur carte
async function getGPSAndShowMap() {
    const adresse = document.getElementById("adresseLivraison").value;
    
    log("🔍 Démarrage GPS + Carte...", 'info');
    updateStatus("🔍 Récupération GPS et affichage sur carte...", 'info');
    
    try {
        const position = await new Promise((resolve, reject) => {
            navigator.geolocation.getCurrentPosition(resolve, reject, {
                enableHighAccuracy: true,
                timeout: 15000
            });
        });
        
        gpsData.latitude = position.coords.latitude;
        gpsData.longitude = position.coords.longitude;
        gpsData.accuracy = position.coords.accuracy;
        gpsData.timestamp = new Date().toISOString();
        
        log(`✅ GPS récupéré avec succès`, 'success');
        log(`   Latitude: ${gpsData.latitude}`, 'success');
        log(`   Longitude: ${gpsData.longitude}`, 'success');
        log(`   Précision: ${gpsData.accuracy}m`, 'success');
        
        // Afficher sur la carte
        showOnMap(gpsData.latitude, gpsData.longitude, 'gps');
        
        // Afficher les coordonnées
        displayCoordinates();
        
        // Activer le bouton de sauvegarde
        document.getElementById("saveBtn").disabled = false;
        
        updateStatus(`✅ GPS récupéré!<br>
                     <strong>Latitude:</strong> ${gpsData.latitude}<br>
                     <strong>Longitude:</strong> ${gpsData.longitude}<br>
                     <strong>Précision:</strong> ${gpsData.accuracy}m`, 'success');
        
    } catch (error) {
        log(`❌ Erreur GPS: ${error.message}`, 'error');
        updateStatus(`❌ Erreur GPS: ${error.message}`, 'danger');
    }
}

// Afficher les coordonnées sur la carte
function showOnMap(lat, lng, type) {
    const color = type === 'gps' ? 'red' : 'blue';
    const label = type === 'gps' ? 'Position GPS' : 'Position Corrigée';
    
    if (type === 'gps' && gpsMarker) {
        map.removeLayer(gpsMarker);
    }
    if (type === 'corrected' && correctedMarker) {
        map.removeLayer(correctedMarker);
    }
    
    const marker = L.circleMarker([lat, lng], {
        radius: 10,
        fillColor: color,
        color: '#000',
        weight: 2,
        opacity: 1,
        fillOpacity: 0.7
    }).addTo(map);
    
    marker.bindPopup(`<b>${label}</b><br>Lat: ${lat}<br>Lng: ${lng}`);
    
    if (type === 'gps') {
        gpsMarker = marker;
    } else {
        correctedMarker = marker;
    }
    
    // Centrer la carte sur le marqueur
    map.setView([lat, lng], 13);
    
    log(`🗺️ Marqueur ${label} affiché sur la carte`, 'success');
}

// Afficher les coordonnées
function displayCoordinates() {
    const coordDiv = document.getElementById("coordinates");
    const detailsDiv = document.getElementById("coordDetails");
    
    let html = '';
    
    if (gpsData.latitude && gpsData.longitude) {
        html += `
            <div class="mb-2">
                <strong>📍 Position GPS :</strong><br>
                Latitude: ${gpsData.latitude}<br>
                Longitude: ${gpsData.longitude}<br>
                Précision: ${gpsData.accuracy}m
            </div>
        `;
    }
    
    if (correctedData.latitude && correctedData.longitude) {
        html += `
            <div class="mb-2">
                <strong>✏️ Position Corrigée :</strong><br>
                Latitude: ${correctedData.latitude}<br>
                Longitude: ${correctedData.longitude}
            </div>
        `;
    }
    
    if (html) {
        detailsDiv.innerHTML = html;
        coordDiv.style.display = 'block';
    }
}

// Gestionnaire de clic sur la carte
function setupMapClick() {
    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        
        log(`🖱️ Clic sur carte - Lat: ${lat}, Lng: ${lng}`, 'info');
        
        // Marquer comme position corrigée
        correctedData.latitude = lat;
        correctedData.longitude = lng;
        correctedData.timestamp = new Date().toISOString();
        
        showOnMap(lat, lng, 'corrected');
        displayCoordinates();
        
        updateStatus(`✏️ Position corrigée!<br>
                     <strong>Nouvelle Latitude:</strong> ${lat}<br>
                     <strong>Nouvelle Longitude:</strong> ${lng}`, 'warning');
        
        log("✅ Position corrigée par clic utilisateur", 'success');
    });
}

// Sauvegarder les coordonnées corrigées
function saveCorrectedGPS() {
    const adresse = document.getElementById("adresseLivraison").value;
    
    // Déterminer quelles coordonnées utiliser
    const finalLat = correctedData.latitude || gpsData.latitude;
    const finalLng = correctedData.longitude || gpsData.longitude;
    
    if (!finalLat || !finalLng) {
        alert("Aucune position GPS disponible!");
        return;
    }
    
    log("💾 Sauvegarde des coordonnées finales...", 'info');
    
    // Préparer les données pour transmission
    const formData = new FormData();
    formData.append("adresse_livraison", adresse || "Adresse non spécifiée");
    formData.append("instructions", "Coordonnées GPS validées via carte interactive");
    formData.append("methode_paiement", "à la livraison");
    formData.append("client_latitude", finalLat.toString());
    formData.append("client_longitude", finalLng.toString());
    formData.append("gps_source", correctedData.latitude ? "CORRECTED" : "AUTO");
    
    log("📋 Données à sauvegarder:", 'info');
    log(`   Adresse: ${adresse}`, 'info');
    log(`   Latitude: ${finalLat} (${correctedData.latitude ? 'CORRIGÉE' : 'GPS AUTO'})`, 'info');
    log(`   Longitude: ${finalLng} (${correctedData.longitude ? 'CORRIGÉE' : 'GPS AUTO'})`, 'info');
    
    // Ici vous pourriez envoyer les données au serveur
    // Pour ce test, on affiche les données
    alert(`✅ Coordonnées prêtes!\n\nAdresse: ${adresse}\nLatitude: ${finalLat}\nLongitude: ${finalLng}\nSource: ${correctedData.latitude ? 'CORRIGÉE' : 'GPS AUTO'}`);
    
    updateStatus("✅ Coordonnées sauvegardées avec succès!", 'success');
    log("🎯 Sauvegarde des coordonnées terminée", 'success');
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    initMap();
    setupMapClick();
    log("🗺️ Système GPS + Carte prêt", 'success');
});
</script>

</body>
</html>