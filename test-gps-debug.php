<?php
/**
 * Test GPS Debug - Vérifier la transmission des données
 */

// Test direct pour vérifier la réception des données GPS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h2>Debug POST Data</h2>";
    echo "<pre>";
    echo "=== TOUTES LES DONNÉES POST ===\n";
    print_r($_POST);
    echo "\n=== DONNÉES GPS SPÉCIFIQUES ===\n";
    
    $client_latitude = isset($_POST['client_latitude']) ? $_POST['client_latitude'] : 'NON DÉFINI';
    $client_longitude = isset($_POST['client_longitude']) ? $_POST['client_longitude'] : 'NON DÉFINI';
    
    echo "client_latitude: " . $client_latitude . "\n";
    echo "client_longitude: " . $client_longitude . "\n";
    
    // Test avec floatval
    $lat_float = floatval($client_latitude);
    $lng_float = floatval($client_longitude);
    
    echo "\n=== APRÈS CONVERSION FLOAT ===\n";
    echo "latitude (float): " . $lat_float . "\n";
    echo "longitude (float): " . $lng_float . "\n";
    
    echo "\n=== VÉRIFICATION ISSET ===\n";
    echo "isset(client_latitude): " . (isset($_POST['client_latitude']) ? 'TRUE' : 'FALSE') . "\n";
    echo "isset(client_longitude): " . (isset($_POST['client_longitude']) ? 'TRUE' : 'FALSE') . "\n";
    
    echo "</pre>";
    
    // Simuler l'insertion en base pour voir si le problème vient de là
    if ($lat_float != 0 && $lng_float != 0) {
        echo "<div class='alert alert-success'>✅ Coordonnées valides détectées !</div>";
        echo "<p>Les données GPS semblent correctes. Le problème pourrait venir de l'insertion en base de données.</p>";
    } else {
        echo "<div class='alert alert-danger'>❌ Problème de conversion des coordonnées</div>";
    }
    
    exit;
}

echo '<!DOCTYPE html>
<html>
<head>
    <title>Test GPS Debug</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h1>🧪 Test GPS Debug</h1>
    <p>Test pour identifier où les données GPS sont perdues</p>
    
    <div class="card">
        <div class="card-header">
            <h5>Instructions</h5>
        </div>
        <div class="card-body">
            <ol>
                <li>Cliquez sur "Obtenir GPS" pour récupérer votre position</li>
                <li>Cliquez sur "Tester Envoi" pour envoyer les données au serveur</li>
                <li>Consultez les résultats pour voir où le problème se situe</li>
            </ol>
        </div>
    </div>
    
    <div class="card mt-3">
        <div class="card-header">
            <h5>Test GPS</h5>
        </div>
        <div class="card-body">
            <button class="btn btn-primary" onclick="getGPS()">📍 Obtenir GPS</button>
            <button class="btn btn-success" onclick="testSend()" id="sendBtn" disabled>📤 Tester Envoi</button>
            
            <div id="gpsData" class="mt-3"></div>
        </div>
    </div>
    
    <div class="card mt-3">
        <div class="card-header">
            <h5>Résultats</h5>
        </div>
        <div class="card-body">
            <div id="results">En attente des données...</div>
        </div>
    </div>
</div>

<script>
let gpsData = {latitude: null, longitude: null};

function updateDisplay(message, type = "info") {
    const div = document.getElementById("gpsData");
    div.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
}

function updateResults(message) {
    const div = document.getElementById("results");
    div.innerHTML = message;
}

async function getGPS() {
    updateDisplay("🔍 Récupération GPS en cours...", "info");
    
    try {
        const position = await new Promise((resolve, reject) => {
            navigator.geolocation.getCurrentPosition(resolve, reject, {
                enableHighAccuracy: true,
                timeout: 10000
            });
        });
        
        gpsData.latitude = position.coords.latitude;
        gpsData.longitude = position.coords.longitude;
        
        updateDisplay(`✅ GPS récupéré!<br>
                      <strong>Latitude:</strong> ${gpsData.latitude}<br>
                      <strong>Longitude:</strong> ${gpsData.longitude}`, "success");
                      
        document.getElementById("sendBtn").disabled = false;
        updateResults("GPS prêt pour l'envoi");
        
    } catch (error) {
        updateDisplay(`❌ Erreur GPS: ${error.message}`, "danger");
    }
}

async function testSend() {
    if (!gpsData.latitude) {
        alert("Obtenez d'abord le GPS!");
        return;
    }
    
    updateDisplay("📤 Envoi des données...", "warning");
    
    const formData = new FormData();
    formData.append("adresse_livraison", "Test Address GPS Debug");
    formData.append("client_latitude", gpsData.latitude);
    formData.append("client_longitude", gpsData.longitude);
    formData.append("test_mode", "gps_debug");
    
    console.log("📋 Données envoyées:");
    for (let [key, value] of formData.entries()) {
        console.log(`  ${key}: ${value}`);
    }
    
    try {
        const response = await fetch("test-gps-debug.php", {
            method: "POST",
            body: formData
        });
        
        const html = await response.text();
        updateResults(html);
        
    } catch (error) {
        updateResults(`❌ Erreur: ${error.message}`);
    }
}
</script>

</body>
</html>';