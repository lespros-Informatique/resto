<!DOCTYPE html>
<html>
<head>
    <title>🧪 Test GPS Debug Final</title>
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
            max-height: 200px;
            overflow-y: auto;
            font-size: 12px;
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <h1>🧪 Test GPS Debug Final - Identification du problème</h1>
    <p class="lead">Test complet pour identifier exactement où les données GPS sont perdues</p>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>📍 Étape 1: Récupération GPS</h5>
                </div>
                <div class="card-body">
                    <button class="btn btn-primary" onclick="getGPS()" id="gpsBtn">📍 Obtenir GPS</button>
                    <button class="btn btn-success" onclick="testDirect()" id="testBtn" disabled>🧪 Test Direct</button>
                    <div id="gpsStatus" class="mt-3"></div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>🎯 Résultats du Test</h5>
                </div>
                <div class="card-body">
                    <div id="results"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-4">
        <h3>📊 Log de Débogage en Temps Réel</h3>
        <div id="debugLog" class="code-display">
            <div class="text-muted">Prêt pour le test...</div>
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
    log("🔍 Démarrage récupération GPS...", 'info');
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
        
        log(`✅ GPS récupéré avec succès`, 'success');
        log(`   Latitude: ${gpsData.latitude}`, 'success');
        log(`   Longitude: ${gpsData.longitude}`, 'success');
        log(`   Timestamp: ${gpsData.timestamp}`, 'success');
        
        updateStatus(`✅ GPS récupéré!<br>
                     <strong>Latitude:</strong> ${gpsData.latitude}<br>
                     <strong>Longitude:</strong> ${gpsData.longitude}`, 'success');
        
        addTestResult("Récupération GPS", "success", `Coordonnées: ${gpsData.latitude}, ${gpsData.longitude}`);
        
        document.getElementById("testBtn").disabled = false;
        
    } catch (error) {
        log(`❌ Erreur GPS: ${error.message}`, 'error');
        updateStatus(`❌ Erreur GPS: ${error.message}`, 'danger');
        addTestResult("Récupération GPS", "error", `Erreur: ${error.message}`);
    }
}

// Fonction de test direct du contrôleur
async function testDirect() {
    if (!gpsData.latitude) {
        alert("Obtenez d'abord le GPS!");
        return;
    }
    
    log("🚀 Début du test direct du contrôleur", 'info');
    addTestResult("Test Direct", "info", "Démarrage du test");
    
    // Étape 1: Préparation des données
    log("📋 Préparation des données à envoyer", 'info');
    const formData = new FormData();
    formData.append("adresse_livraison", "Test GPS Debug Address");
    formData.append("instructions", "Test GPS Debug Instructions");
    formData.append("methode_paiement", "à la livraison");
    formData.append("client_latitude", gpsData.latitude.toString());
    formData.append("client_longitude", gpsData.longitude.toString());
    
    log("📄 Données préparées:", 'info');
    for (let [key, value] of formData.entries()) {
        log(`   ${key}: ${value}`, 'info');
    }
    
    addTestResult("Préparation des données", "success", "Données formatées correctement");
    
    // Étape 2: Envoi vers le serveur
    log("📤 Envoi des données vers le serveur", 'info');
    updateStatus("📤 Envoi vers serveur...", 'warning');
    
    try {
        log("🌐 Requête HTTP en cours...", 'info');
        const response = await fetch("test-gps-controleur.php", {
            method: "POST",
            body: formData
        });
        
        log(`📊 Réponse reçue - Status: ${response.status}`, response.ok ? 'success' : 'error');
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        addTestResult("Envoi vers serveur", "success", `HTTP ${response.status} - Réponse reçue`);
        
        // Étape 3: Analyse de la réponse
        log("📄 Analyse de la réponse", 'info');
        const html = await response.text();
        
        // Extraire les informations importantes du HTML de réponse
        const responseData = {
            status: response.status,
            statusText: response.statusText,
            html: html
        };
        
        // Vérifier si la réponse contient les données GPS
        const gpsInResponse = html.includes('GPS Data Analysis') || html.includes('client_latitude');
        log(`🔍 GPS détecté dans la réponse: ${gpsInResponse ? 'OUI' : 'NON'}`, gpsInResponse ? 'success' : 'error');
        
        addTestResult("Analyse de la réponse", gpsInResponse ? "success" : "warning", 
                     `GPS dans réponse: ${gpsInResponse ? 'OUI' : 'NON'}`);
        
        // Étape 4: Affichage des résultats
        log("📊 Affichage des résultats détaillés", 'info');
        displayResults(responseData);
        
        // Afficher la réponse complète dans le log
        log("📄 Réponse complète du serveur:", 'info');
        log(html, 'info');
        
    } catch (error) {
        log(`❌ Erreur lors du test: ${error.message}`, 'error');
        addTestResult("Test direct", "error", `Erreur: ${error.message}`);
        updateStatus(`❌ Erreur: ${error.message}`, 'danger');
    }
}

// Fonction pour afficher les résultats détaillés
function displayResults(responseData) {
    const resultsDiv = document.getElementById("results");
    
    resultsDiv.innerHTML += `
        <div class="step success">
            <h6>📊 Résultats Finaux</h6>
            <p><strong>Statut HTTP:</strong> ${responseData.status}</p>
            <p><strong>Données GPS envoyées:</strong></p>
            <ul>
                <li>Latitude: ${gpsData.latitude}</li>
                <li>Longitude: ${gpsData.longitude}</li>
                <li>Timestamp: ${gpsData.timestamp}</li>
            </ul>
            <details>
                <summary>Voir la réponse complète du serveur</summary>
                <div class="code-display mt-2">${responseData.html}</div>
            </details>
        </div>
    `;
    
    updateStatus("✅ Test terminé! Consultez les résultats ci-dessus.", 'success');
    log("🎯 Test terminé avec succès!", 'success');
}
</script>

</body>
</html>