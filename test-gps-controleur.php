<?php
/**
 * Test GPS Contrôleur - Test direct du contrôleur commandes
 */

// Inclure le contrôleur pour test direct
require_once 'controllers/commandes/CommandesController.php';

// Test direct si POST reçu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<!DOCTYPE html><html><head><title>Debug Contrôleur</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>";
    echo "</head><body class='p-4'><div class='container'>";
    
    echo "<h2>🧪 Test Direct du Contrôleur GPS</h2>";
    
    echo "<h3>Données POST reçues :</h3>";
    echo "<div class='alert alert-info'><pre>";
    print_r($_POST);
    echo "</pre></div>";
    
    // Créer instance du contrôleur
    $controller = new CommandesController();
    
    echo "<h3>Test d'appel direct :</h3>";
    
    // Appeler la méthode createFromCart directement
    try {
        ob_start();
        $controller->createFromCart();
        $output = ob_get_clean();
        
        echo "<div class='alert alert-success'>";
        echo "<h4>✅ Méthode appelée avec succès</h4>";
        echo "<p>Output capturé :</p>";
        echo "<pre>" . htmlspecialchars($output) . "</pre>";
        echo "</div>";
        
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>";
        echo "<h4>❌ Erreur lors de l'appel</h4>";
        echo "<p>Message : " . $e->getMessage() . "</p>";
        echo "</div>";
    }
    
    echo "</div></body></html>";
    exit;
}

echo '<!DOCTYPE html>
<html>
<head>
    <title>Test GPS Contrôleur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h1>🧪 Test GPS Contrôleur</h1>
    <p>Test direct du contrôleur CommandesController avec données GPS</p>
    
    <div class="card">
        <div class="card-header">
            <h5>Instructions</h5>
        </div>
        <div class="card-body">
            <p>Ce test envoie directement les données GPS au contrôleur commandes pour voir :</p>
            <ul>
                <li>Si les données POST arrivent correctement</li>
                <li>Si la méthode createFromCart fonctionne</li>
                <li>Où exactement les données GPS sont perdues</li>
            </ul>
        </div>
    </div>
    
    <div class="card mt-3">
        <div class="card-header">
            <h5>Test GPS</h5>
        </div>
        <div class="card-body">
            <button class="btn btn-primary" onclick="getGPS()">📍 Obtenir GPS</button>
            <button class="btn btn-success" onclick="testController()" id="testBtn" disabled>🧪 Tester Contrôleur</button>
            
            <div id="gpsStatus" class="mt-3"></div>
        </div>
    </div>
    
    <div class="card mt-3">
        <div class="card-header">
            <h5>Log en Temps Réel</h5>
        </div>
        <div class="card-body">
            <div id="logOutput" style="background: #f8f9fa; padding: 10px; border-radius: 4px; font-family: monospace; max-height: 300px; overflow-y: auto;">
                <div class="text-muted">Prêt pour le test...</div>
            </div>
        </div>
    </div>
</div>

<script>
let gpsData = {latitude: null, longitude: null};

function log(message) {
    const timestamp = new Date().toLocaleTimeString();
    const logDiv = document.getElementById("logOutput");
    logDiv.innerHTML += `<div>[${timestamp}] ${message}</div>`;
    logDiv.scrollTop = logDiv.scrollHeight;
    console.log(`[${timestamp}] ${message}`);
}

function updateStatus(message, type = "info") {
    const div = document.getElementById("gpsStatus");
    div.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
}

async function getGPS() {
    log("🔍 Démarrage récupération GPS...");
    updateStatus("🔍 Récupération GPS en cours...", "info");
    
    try {
        const position = await new Promise((resolve, reject) => {
            navigator.geolocation.getCurrentPosition(resolve, reject, {
                enableHighAccuracy: true,
                timeout: 10000
            });
        });
        
        gpsData.latitude = position.coords.latitude;
        gpsData.longitude = position.coords.longitude;
        
        log(`✅ GPS récupéré: ${gpsData.latitude}, ${gpsData.longitude}`);
        updateStatus(`✅ GPS récupéré!<br>
                     <strong>Latitude:</strong> ${gpsData.latitude}<br>
                     <strong>Longitude:</strong> ${gpsData.longitude}`, "success");
                     
        document.getElementById("testBtn").disabled = false;
        log("GPS prêt pour test contrôleur");
        
    } catch (error) {
        log(`❌ Erreur GPS: ${error.message}`);
        updateStatus(`❌ Erreur GPS: ${error.message}`, "danger");
    }
}

async function testController() {
    if (!gpsData.latitude) {
        alert("Obtenez d'abord le GPS!");
        return;
    }
    
    log("📤 Préparation envoi vers contrôleur...");
    
    const formData = new FormData();
    formData.append("adresse_livraison", "Test GPS Debug Address");
    formData.append("instructions", "Test GPS Debug Instructions");
    formData.append("methode_paiement", "à la livraison");
    formData.append("client_latitude", gpsData.latitude);
    formData.append("client_longitude", gpsData.longitude);
    
    log("📋 Données à envoyer:");
    for (let [key, value] of formData.entries()) {
        log(`  ${key}: ${value}`);
    }
    
    updateStatus("📤 Envoi vers contrôleur...", "warning");
    
    try {
        log("🌐 Envoi requête HTTP...");
        const response = await fetch("test-gps-controleur.php", {
            method: "POST",
            body: formData
        });
        
        log("✅ Réponse reçue");
        const html = await response.text();
        
        log("📄 Affichage des résultats...");
        document.body.innerHTML = html;
        
    } catch (error) {
        log(`❌ Erreur: ${error.message}`);
        updateStatus(`❌ Erreur: ${error.message}`, "danger");
    }
}
</script>

</body>
</html>';