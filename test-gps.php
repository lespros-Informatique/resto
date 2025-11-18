<?php
/**
 * Test GPS Integration for Restaurant Orders
 * Page de test pour vérifier la récupération et l'enregistrement GPS
 */

require_once 'config/config.php';

// Test GPS endpoints
echo '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test GPS - Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3><i class="fas fa-satellite-dish"></i> Test GPS - Restaurant</h3>
                </div>
                <div class="card-body">
                    
                    <!-- GPS Status -->
                    <div class="alert alert-info" id="gps-status">
                        <i class="fas fa-info-circle"></i> Initialisation du GPS...
                    </div>
                    
                    <!-- Current Position Display -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-map-marker-alt"></i> Position Actuelle</h5>
                        </div>
                        <div class="card-body">
                            <div id="position-display">
                                <p class="text-muted">Aucune position GPS disponible</p>
                            </div>
                            <button class="btn btn-outline-primary" onclick="refreshGPS()">
                                <i class="fas fa-refresh"></i> Actualiser Position
                            </button>
                        </div>
                    </div>
                    
                    <!-- GPS Tracking Controls -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5><i class="fas fa-route"></i> Contrôles de Suivi</h5>
                        </div>
                        <div class="card-body">
                            <button class="btn btn-success" onclick="startTracking()">
                                <i class="fas fa-play"></i> Démarrer Suivi
                            </button>
                            <button class="btn btn-danger" onclick="stopTracking()">
                                <i class="fas fa-stop"></i> Arrêter Suivi
                            </button>
                            <button class="btn btn-warning" onclick="testSendToServer()">
                                <i class="fas fa-cloud-upload-alt"></i> Tester Envoi Serveur
                            </button>
                        </div>
                    </div>
                    
                    <!-- Test Results -->
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-clipboard-list"></i> Résultats des Tests</h5>
                        </div>
                        <div class="card-body">
                            <div id="test-results">
                                <p class="text-muted">Aucun test effectué</p>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GPS Tracking System -->
<script src="public/assets/js/gps-tracking.js"></script>

<script>
let testResults = [];

function logTest(message, type = "info") {
    const timestamp = new Date().toLocaleTimeString();
    const logEntry = `[${timestamp}] ${message}`;
    testResults.push(`<div class="alert alert-${type} alert-sm">${logEntry}</div>`);
    
    document.getElementById("test-results").innerHTML = testResults.join("");
    console.log(logEntry);
}

function updatePositionDisplay(position) {
    if (!position) {
        document.getElementById("position-display").innerHTML = `
            <p class="text-danger"><i class="fas fa-times"></i> Position non disponible</p>
        `;
        return;
    }
    
    document.getElementById("position-display").innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <strong>Latitude:</strong> ${position.latitude.toFixed(6)}<br>
                <strong>Longitude:</strong> ${position.longitude.toFixed(6)}<br>
                <strong>Précision:</strong> ±${Math.round(position.accuracy)}m
            </div>
            <div class="col-md-6">
                <strong>Heure:</strong> ${new Date(position.timestamp).toLocaleString()}<br>
                <strong>Source:</strong> GPS
            </div>
        </div>
        <div class="mt-2">
            <a href="https://www.google.com/maps?q=${position.latitude},${position.longitude}" 
               target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-external-link-alt"></i> Voir sur Google Maps
            </a>
        </div>
    `;
}

async function refreshGPS() {
    logTest("Actualisation de la position GPS...", "info");
    try {
        const position = await window.gpsTracker.getCurrentPosition();
        updatePositionDisplay(position);
        logTest("Position GPS récupérée avec succès", "success");
    } catch (error) {
        logTest(`Erreur GPS: ${error.message}`, "danger");
    }
}

function startTracking() {
    logTest("Démarrage du suivi GPS...", "info");
    window.gpsTracker.startTracking(10000); // Update every 10 seconds
    logTest("Suivi GPS démarré", "success");
}

function stopTracking() {
    logTest("Arrêt du suivi GPS...", "info");
    window.gpsTracker.stopTracking();
    logTest("Suivi GPS arrêté", "warning");
}

async function testSendToServer() {
    const testCommandeId = "TEST-" + Date.now();
    logTest(`Test d\'envoi GPS pour commande: ${testCommandeId}`, "info");
    
    try {
        // Simulate a test order
        const result = await window.gpsTracker.sendToServer(testCommandeId, "test");
        logTest("Données GPS envoyées au serveur avec succès", "success");
        console.log("Server response:", result);
    } catch (error) {
        logTest(`Erreur lors de l\'envoi: ${error.message}`, "danger");
    }
}

// Initialize GPS when page loads
document.addEventListener("DOMContentLoaded", async function() {
    logTest("Page de test GPS initialisée", "info");
    
    // Initialize GPS
    try {
        const initialized = await window.gpsTracker.init();
        if (initialized) {
            document.getElementById("gps-status").innerHTML = 
                '<i class="fas fa-check-circle text-success"></i> GPS initialisé avec succès';
            document.getElementById("gps-status").className = "alert alert-success";
            logTest("GPS initialisé avec succès", "success");
            
            // Display initial position
            const position = window.gpsTracker.getCurrentPositionSync();
            if (position) {
                updatePositionDisplay(position);
                logTest("Position initiale affichée", "success");
            }
        } else {
            document.getElementById("gps-status").innerHTML = 
                '<i class="fas fa-times-circle text-danger"></i> Échec de l\'initialisation GPS';
            document.getElementById("gps-status").className = "alert alert-danger";
            logTest("Échec de l'initialisation GPS", "danger");
        }
    } catch (error) {
        document.getElementById("gps-status").innerHTML = 
            `<i class="fas fa-exclamation-triangle text-warning"></i> Erreur: ${error.message}`;
        document.getElementById("gps-status").className = "alert alert-warning";
        logTest(`Erreur d'initialisation: ${error.message}`, "danger");
    }
    
    // Setup callbacks
    window.gpsTracker.onLocationUpdate(function(position) {
        updatePositionDisplay(position);
        logTest(`Position mise à jour: ${position.latitude.toFixed(6)}, ${position.longitude.toFixed(6)}`, "info");
    });
    
    window.gpsTracker.onError(function(error) {
        logTest(`Erreur GPS: ${error.message}`, "danger");
    });
    
    window.gpsTracker.onPermissionDenied(function() {
        logTest("Permission GPS refusée par l'utilisateur", "warning");
    });
});

// Test manual endpoint access
function testEndpoint() {
    logTest("Test de l'endpoint updateLocation", "info");
    
    const formData = new FormData();
    formData.append('commande_id', 'TEST-' + Date.now());
    formData.append('latitude', '5.3600'); // Abidjan latitude
    formData.append('longitude', '-4.0083'); // Abidjan longitude
    formData.append('statut', 'test');
    
    fetch('commandes/updateLocation', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        logTest(`Endpoint response: ${JSON.stringify(result)}`, "info");
    })
    .catch(error => {
        logTest(`Endpoint error: ${error.message}`, "danger");
    });
}
</script>

</body>
</html>';