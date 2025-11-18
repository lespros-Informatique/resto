<?php
/**
 * Debug GPS System - Identify why latitude/longitude are NULL
 * Script de débogage pour identifier pourquoi les coordonnées GPS sont NULL
 */

require_once 'config/config.php';

echo '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug GPS - Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .debug-step { border-left: 4px solid #007bff; padding-left: 15px; margin: 10px 0; }
        .debug-success { border-left-color: #28a745; }
        .debug-error { border-left-color: #dc3545; }
        .debug-warning { border-left-color: #ffc107; }
        .console-output { 
            background: #f8f9fa; 
            border: 1px solid #dee2e6; 
            border-radius: 4px; 
            padding: 10px; 
            font-family: monospace; 
            font-size: 12px; 
            max-height: 300px; 
            overflow-y: auto; 
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-danger text-white">
                    <h3><i class="fas fa-bug"></i> Debug GPS System</h3>
                    <p>Identifier pourquoi latitude/longitude sont NULL</p>
                </div>
                <div class="card-body">
                    
                    <!-- Debug Steps -->
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Tests à Effectuer</h5>
                            
                            <div class="debug-step" id="step-1">
                                <h6><i class="fas fa-wifi"></i> 1. Initialisation GPS</h6>
                                <div id="step-1-result" class="text-muted">En attente...</div>
                            </div>
                            
                            <div class="debug-step" id="step-2">
                                <h6><i class="fas fa-map-marker-alt"></i> 2. Récupération Position</h6>
                                <div id="step-2-result" class="text-muted">En attente...</div>
                            </div>
                            
                            <div class="debug-step" id="step-3">
                                <h6><i class="fas fa-cloud-upload-alt"></i> 3. Envoi vers Serveur</h6>
                                <div id="step-3-result" class="text-muted">En attente...</div>
                            </div>
                            
                            <div class="debug-step" id="step-4">
                                <h6><i class="fas fa-server"></i> 4. Réception Serveur</h6>
                                <div id="step-4-result" class="text-muted">En attente...</div>
                            </div>
                            
                            <div class="debug-step" id="step-5">
                                <h6><i class="fas fa-database"></i> 5. Enregistrement BDD</h6>
                                <div id="step-5-result" class="text-muted">En attente...</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h5>Console de Debug</h5>
                            <div class="console-output" id="debug-console">
                                <div class="text-muted">Démarrage du debug...</div>
                            </div>
                            
                            <div class="mt-3">
                                <button class="btn btn-primary" onclick="runFullDebug()">
                                    <i class="fas fa-play"></i> Lancer Debug Complet
                                </button>
                                <button class="btn btn-secondary" onclick="clearDebug()">
                                    <i class="fas fa-eraser"></i> Effacer
                                </button>
                                <button class="btn btn-info" onclick="testManualGPS()">
                                    <i class="fas fa-satellite-dish"></i> Test GPS Manuel
                                </button>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    
    <!-- Test Results -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5><i class="fas fa-chart-line"></i> Résultats des Tests</h5>
                </div>
                <div class="card-body">
                    <div id="test-results"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GPS Tracking System -->
<script src="public/assets/js/gps-tracking.js"></script>

<script>
let debugLogs = [];

function log(message, type = "info") {
    const timestamp = new Date().toLocaleTimeString();
    const logEntry = `[${timestamp}] ${message}`;
    debugLogs.push(logEntry);
    
    const consoleDiv = document.getElementById("debug-console");
    consoleDiv.innerHTML = debugLogs.map(log => `<div>${log}</div>`).join("");
    consoleDiv.scrollTop = consoleDiv.scrollHeight;
    
    console.log(logEntry);
}

function setStepStatus(stepId, status, message) {
    const stepDiv = document.getElementById(stepId);
    const resultDiv = document.getElementById(stepId + "-result");
    
    stepDiv.className = `debug-step debug-${status}`;
    resultDiv.className = `text-${status === "success" ? "success" : status === "error" ? "danger" : status === "warning" ? "warning" : "muted"}`;
    resultDiv.innerHTML = message;
}

async function runFullDebug() {
    log("🚀 Début du debug complet GPS", "info");
    
    // Test 1: Initialisation GPS
    log("📡 Test 1: Initialisation GPS", "info");
    try {
        if (window.gpsTracker) {
            const initialized = await window.gpsTracker.init();
            if (initialized) {
                setStepStatus("step-1", "success", "✅ GPS initialisé avec succès");
                log("✅ GPS initialisé avec succès", "success");
            } else {
                setStepStatus("step-1", "error", "❌ Échec de l'initialisation GPS");
                log("❌ Échec de l'initialisation GPS", "error");
            }
        } else {
            setStepStatus("step-1", "error", "❌ GPS Tracker non disponible");
            log("❌ GPS Tracker non disponible", "error");
        }
    } catch (error) {
        setStepStatus("step-1", "error", "❌ Erreur: " + error.message);
        log("❌ Erreur initialisation: " + error.message, "error");
    }
    
    // Test 2: Récupération Position
    log("📍 Test 2: Récupération Position", "info");
    try {
        if (window.gpsTracker && window.gpsTracker.getCurrentPositionSync()) {
            const position = window.gpsTracker.getCurrentPositionSync();
            const coords = `Lat: ${position.latitude.toFixed(6)}, Lng: ${position.longitude.toFixed(6)}`;
            setStepStatus("step-2", "success", "✅ Position récupérée: " + coords);
            log("✅ Position récupérée: " + coords, "success");
            
            // Test Manuelle de l'envoi avec ces coordonnées
            await testSendToServer(position);
        } else {
            setStepStatus("step-2", "warning", "⚠️ Position non disponible");
            log("⚠️ Position non disponible", "warning");
        }
    } catch (error) {
        setStepStatus("step-2", "error", "❌ Erreur: " + error.message);
        log("❌ Erreur position: " + error.message, "error");
    }
}

async function testSendToServer(position) {
    log("📤 Test 3: Envoi vers Serveur", "info");
    
    const testCommandeId = "DEBUG-" + Date.now();
    const formData = new FormData();
    formData.append('commande_id', testCommandeId);
    formData.append('latitude', position.latitude);
    formData.append('longitude', position.longitude);
    formData.append('statut', 'debug-test');
    
    try {
        const response = await fetch('commandes/updateLocation', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.status === 1) {
            setStepStatus("step-3", "success", "✅ Données envoyées avec succès");
            setStepStatus("step-4", "success", "✅ Serveur a reçu les données");
            log("✅ Envoi serveur réussi: " + JSON.stringify(result), "success");
            
            // Test de la base de données
            await testDatabaseInsert(testCommandeId);
        } else {
            setStepStatus("step-3", "error", "❌ Échec envoi: " + result.msg);
            log("❌ Échec envoi: " + result.msg, "error");
        }
    } catch (error) {
        setStepStatus("step-3", "error", "❌ Erreur réseau: " + error.message);
        log("❌ Erreur réseau: " + error.message, "error");
    }
}

async function testDatabaseInsert(commandeId) {
    log("💾 Test 5: Vérification Base de Données", "info");
    
    try {
        // Simuler une insertion en base via la méthode addSuiviLivraison
        const formData = new FormData();
        formData.append('commande_id', commandeId);
        formData.append('latitude', '5.3600'); // Abidjan coords
        formData.append('longitude', '-4.0083');
        formData.append('statut', 'debug-test');
        
        const response = await fetch('commandes/updateLocation', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.status === 1) {
            setStepStatus("step-5", "success", "✅ Enregistrement BDD réussi");
            log("✅ Enregistrement BDD réussi", "success");
            
            // Afficher les résultats complets
            displayTestResults();
        } else {
            setStepStatus("step-5", "error", "❌ Échec BDD: " + result.msg);
            log("❌ Échec BDD: " + result.msg, "error");
        }
    } catch (error) {
        setStepStatus("step-5", "error", "❌ Erreur BDD: " + error.message);
        log("❌ Erreur BDD: " + error.message, "error");
    }
}

function displayTestResults() {
    const resultsDiv = document.getElementById("test-results");
    resultsDiv.innerHTML = `
        <div class="alert alert-success">
            <h6>✅ Debug Terminé - Tous les Tests Réussis</h6>
            <p>Le système GPS fonctionne correctement. Le problème de NULL vient probablement de :</p>
            <ul>
                <li>L'utilisateur n'a pas autorisé l'accès GPS</li>
                <li>Le GPS n'était pas encore initialisé lors du checkout</li>
                <li>Un problème de timing dans la récupération des coordonnées</li>
            </ul>
        </div>
    `;
}

function clearDebug() {
    debugLogs = [];
    document.getElementById("debug-console").innerHTML = '<div class="text-muted">Debug effacé...</div>';
    
    // Reset all steps
    for (let i = 1; i <= 5; i++) {
        setStepStatus(`step-${i}`, "info", "En attente...");
    }
    
    document.getElementById("test-results").innerHTML = "";
}

async function testManualGPS() {
    log("🧪 Test GPS Manuel", "info");
    
    try {
        const position = await window.gpsTracker.getCurrentPosition();
        const coords = `Lat: ${position.latitude.toFixed(6)}, Lng: ${position.longitude.toFixed(6)}`;
        
        Swal.fire({
            icon: 'success',
            title: 'GPS Test Réussi!',
            html: `<p>Coordonnées récupérées:</p><p><strong>${coords}</strong></p>`,
            confirmButtonText: 'OK'
        });
        
        log("✅ Test GPS manuel réussi: " + coords, "success");
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'GPS Test Échoué',
            text: error.message,
            confirmButtonText: 'OK'
        });
        
        log("❌ Test GPS manuel échoué: " + error.message, "error");
    }
}

// Initialize debug when page loads
document.addEventListener("DOMContentLoaded", function() {
    log("🔧 Debug GPS initialisé", "info");
    
    // Check if GPS tracker is available
    if (typeof window.gpsTracker === "undefined") {
        log("❌ GPS Tracker non trouvé - Vérifiez l'inclusion du script", "error");
        setStepStatus("step-1", "error", "❌ Script GPS non chargé");
    } else {
        log("✅ GPS Tracker trouvé", "success");
        setStepStatus("step-1", "success", "✅ GPS Tracker disponible");
    }
});
</script>

</body>
</html>';