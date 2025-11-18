<?php
/**
 * Test GPS Contrôleur Corrigé - Test Final
 * Utilise le contrôleur corrigé pour valider la transmission GPS complète
 */

// Inclure le contrôleur corrigé
require_once 'controllers/commandes/CommandesControllerFixed.php';

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $controller = new CommandesControllerFixed();
    $controller->createFromCart();
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>🧪 Test GPS Contrôleur Corrigé - Final</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .code-display {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            max-height: 400px;
            overflow-y: auto;
            font-size: 12px;
            white-space: pre-wrap;
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <h1>🧪 Test GPS Contrôleur Corrigé - Final</h1>
    <p class="lead">Test final avec le contrôleur corrigé pour validation complète GPS</p>
    
    <div class="alert alert-success">
        <h5>🎯 Contrôleur Corrigé</h5>
        <p>Ce test utilise le <strong>CommandesControllerFixed.php</strong> qui force les réponses JSON strictes.</p>
        <p><strong>Améliorations :</strong> Headers JSON stricts, logging exhaustif, validation renforcée</p>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>📍 Test GPS Contrôleur Final</h5>
                </div>
                <div class="card-body">
                    <button class="btn btn-primary" onclick="getGPS()" id="gpsBtn">📍 Obtenir GPS</button>
                    <button class="btn btn-success" onclick="testFixedController()" id="testBtn" disabled>🧪 Test Contrôleur Corrigé</button>
                    <div id="gpsStatus" class="mt-3"></div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>🎯 Résultats Finaux</h5>
                </div>
                <div class="card-body">
                    <div id="results"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-4">
        <h3>📊 Log de Débogage Contrôleur Corrigé</h3>
        <div id="debugLog" class="code-display">
            <div class="text-muted">Prêt pour le test avec contrôleur corrigé...</div>
        </div>
    </div>
</div>

<script>
// Variables globales
let gpsData = {latitude: null, longitude: null, timestamp: null};
let testResults = [];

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

// Fonction pour ajouter un résultat de test
function addTestResult(step, status, details) {
    const result = {step, status, details, timestamp: new Date().toLocaleTimeString()};
    testResults.push(result);
    
    const resultsDiv = document.getElementById("results");
    const statusClass = status === 'success' ? 'success' : status === 'error' ? 'danger' : 'warning';
    const icon = status === 'success' ? '✅' : status === 'error' ? '❌' : '⚠️';
    
    resultsDiv.innerHTML += `
        <div class="step ${statusClass}">
            <h6>${icon} ${step}</h6>
            <p class="mb-1">${details}</p>
            <small class="text-muted">${result.timestamp}</small>
        </div>
    `;
}

// Fonction pour récupérer le GPS
async function getGPS() {
    log("🔍 Démarrage récupération GPS pour contrôleur corrigé...", 'info');
    updateStatus("🔍 Récupération GPS en cours...", 'info');
    
    try {
        const position = await new Promise((resolve, reject) => {
            navigator.geolocation.getCurrentPosition(resolve, reject, {
                enableHighAccuracy: true,
                timeout: 10000
            });
        });
        
        gpsData.latitude = position.coords.latitude;
        gpsData.longitude = position.coords.longitude;
        gpsData.timestamp = new Date().toISOString();
        
        log(`✅ GPS récupéré avec succès pour contrôleur corrigé`, 'success');
        log(`   Latitude: ${gpsData.latitude}`, 'success');
        log(`   Longitude: ${gpsData.longitude}`, 'success');
        log(`   Timestamp: ${gpsData.timestamp}`, 'success');
        
        updateStatus(`✅ GPS récupéré pour contrôleur corrigé!<br>
                     <strong>Latitude:</strong> ${gpsData.latitude}<br>
                     <strong>Longitude:</strong> ${gpsData.longitude}`, 'success');
        
        addTestResult("Récupération GPS Contrôleur Corrigé", "success", `Coordonnées: ${gpsData.latitude}, ${gpsData.longitude}`);
        
        document.getElementById("testBtn").disabled = false;
        
    } catch (error) {
        log(`❌ Erreur GPS contrôleur corrigé: ${error.message}`, 'error');
        updateStatus(`❌ Erreur GPS: ${error.message}`, 'danger');
        addTestResult("Récupération GPS Contrôleur Corrigé", "error", `Erreur: ${error.message}`);
    }
}

// Fonction de test du contrôleur corrigé
async function testFixedController() {
    if (!gpsData.latitude) {
        alert("Obtenez d'abord le GPS!");
        return;
    }
    
    log("🚀 Début du test contrôleur corrigé", 'info');
    addTestResult("Test Contrôleur Corrigé", "info", "Test avec CommandesControllerFixed.php");
    
    // Préparation des données
    log("📋 Préparation des données pour contrôleur corrigé", 'info');
    const formData = new FormData();
    formData.append("adresse_livraison", "Test GPS Contrôleur Corrigé Address");
    formData.append("instructions", "Test GPS Contrôleur Corrigé Instructions");
    formData.append("methode_paiement", "à la livraison");
    formData.append("client_latitude", gpsData.latitude.toString());
    formData.append("client_longitude", gpsData.longitude.toString());
    
    log("📄 Données préparées pour contrôleur corrigé:", 'info');
    for (let [key, value] of formData.entries()) {
        log(`   ${key}: ${value}`, 'info');
    }
    
    addTestResult("Préparation des données", "success", "Données formatées pour contrôleur corrigé");
    
    // Envoi vers le contrôleur corrigé
    log("📤 Envoi des données vers contrôleur corrigé", 'info');
    updateStatus("📤 Envoi vers contrôleur corrigé...", 'warning');
    
    try {
        log("🌐 Requête HTTP vers contrôleur corrigé...", 'info');
        const response = await fetch("test-gps-controleur-final.php", {
            method: "POST",
            body: formData
        });
        
        log(`📊 Réponse reçue - Status: ${response.status}`, response.ok ? 'success' : 'error');
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        addTestResult("Envoi vers contrôleur corrigé", "success", `HTTP ${response.status} - Réponse reçue`);
        
        // Vérifier le type de contenu
        const contentType = response.headers.get('content-type');
        log(`📄 Content-Type: ${contentType}`, contentType && contentType.includes('json') ? 'success' : 'warning');
        
        // Parser la réponse JSON
        log("📄 Parsing de la réponse JSON contrôleur corrigé...", 'info');
        const jsonData = await response.json();
        
        log("✅ JSON parsé avec succès depuis contrôleur corrigé!", 'success');
        log(`📊 Status: ${jsonData.status}`, jsonData.status ? 'success' : 'error');
        log(`📝 Message: ${jsonData.msg}`, 'info');
        
        // Analyser les données GPS dans la réponse
        if (jsonData.data) {
            const gpsCoords = jsonData.data.client_coordinates;
            if (gpsCoords) {
                log(`📍 GPS Status dans réponse: SUCCÈS`, 'success');
                log(`📍 Latitude reçue: ${gpsCoords.latitude}`, gpsCoords.latitude ? 'success' : 'error');
                log(`📍 Longitude reçue: ${gpsCoords.longitude}`, gpsCoords.longitude ? 'success' : 'error');
            }
        }
        
        addTestResult("Réponse JSON contrôleur corrigé", "success", `Status: ${jsonData.status}, GPS: ${jsonData.data?.client_coordinates ? 'REÇU' : 'MANQUANT'}`);
        
        // Affichage des résultats finaux
        displayFixedResults(jsonData);
        
    } catch (error) {
        log(`❌ Erreur lors du test contrôleur corrigé: ${error.message}`, 'error');
        log(`❌ Stack: ${error.stack}`, 'error');
        addTestResult("Test Contrôleur Corrigé", "error", `Erreur: ${error.message}`);
        updateStatus(`❌ Erreur: ${error.message}`, 'danger');
    }
}

// Fonction pour afficher les résultats du contrôleur corrigé
function displayFixedResults(jsonData) {
    const resultsDiv = document.getElementById("results");
    
    const gpsCoords = jsonData.data?.client_coordinates;
    const gpsStatus = gpsCoords && gpsCoords.latitude && gpsCoords.longitude ? 'SUCCESS' : 'MISSING';
    const gpsColor = gpsStatus === 'SUCCESS' ? 'success' : 'warning';
    
    resultsDiv.innerHTML += `
        <div class="step success">
            <h6>🎯 Résultats Finaux Contrôleur Corrigé</h6>
            <p><strong>Status:</strong> ${jsonData.status ? 'SUCCÈS' : 'ÉCHEC'}</p>
            <p><strong>Message:</strong> ${jsonData.msg}</p>
            <p><strong>Code Commande:</strong> ${jsonData.data?.code_commande || 'N/A'}</p>
            <p><strong>GPS Status:</strong> <span class="text-${gpsColor}">${gpsStatus}</span></p>
            <p><strong>Données GPS reçues:</strong></p>
            <ul>
                <li>Latitude: ${gpsCoords?.latitude || 'NON REÇUE'}</li>
                <li>Longitude: ${gpsCoords?.longitude || 'NON REÇUE'}</li>
                <li>GPS Activé: ${jsonData.data?.gps_enabled ? 'OUI' : 'NON'}</li>
            </ul>
            <details>
                <summary>Données complètes de la réponse</summary>
                <pre class="mt-2">${JSON.stringify(jsonData, null, 2)}</pre>
            </details>
        </div>
    `;
    
    const successMessage = jsonData.status ? 
        "✅ Test contrôleur corrigé terminé avec succès! GPS transmis correctement!" : 
        "⚠️ Test contrôleur corrigé terminé mais avec des erreurs";
    
    updateStatus(successMessage, jsonData.status ? 'success' : 'warning');
    log("🎯 Test contrôleur corrigé terminé!", jsonData.status ? 'success' : 'warning');
}
</script>

</body>
</html>