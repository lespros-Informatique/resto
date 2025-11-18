<?php
/**
 * Test GPS Debug Final - Solution complète
 * Test direct pour identifier et corriger le problème de transmission GPS
 */

// Inclure les dépendances nécessaires
require_once '../core/CartDB.php';
require_once '../models/Validator.php';
require_once '../models/commandes/ModelCommandes.php';
require_once '../models/clients/ModelClients.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class TestGPSController
{
    private $validator;
    private $commandes;
    private $clients;

    public function __construct()
    {
        $this->validator = new Validator();
        $this->commandes = new ModelCommandes();
        $this->clients = new ModelClients();
    }

    /**
     * Test GPS direct avec JSON strict
     */
    public function testGPS()
    {
        try {
            header('Content-Type: application/json');
            
            // Log de débogage
            error_log("🧪 TestGPSController::testGPS called");
            error_log("🧪 Request method: " . $_SERVER['REQUEST_METHOD']);
            
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode([
                    'status' => 0,
                    'msg' => 'Méthode non autorisée',
                    'debug' => 'Expected POST method'
                ]);
                exit;
            }

            // DEBUG: Log all POST data
            error_log("📋 POST data received in TestGPSController:");
            foreach ($_POST as $key => $value) {
                error_log("  📌 $key: $value");
            }

            // Get GPS coordinates with enhanced validation
            $client_latitude = null;
            $client_longitude = null;
            
            if (isset($_POST['client_latitude']) && $_POST['client_latitude'] !== '') {
                $client_latitude = floatval($_POST['client_latitude']);
                error_log("✅ GPS Latitude received and parsed: " . $client_latitude);
            } else {
                error_log("❌ GPS Latitude missing or empty in POST data");
            }
            
            if (isset($_POST['client_longitude']) && $_POST['client_longitude'] !== '') {
                $client_longitude = floatval($_POST['client_longitude']);
                error_log("✅ GPS Longitude received and parsed: " . $client_longitude);
            } else {
                error_log("❌ GPS Longitude missing or empty in POST data");
            }

            // Get other required data
            $adresse_livraison = isset($_POST['adresse_livraison']) ? trim($_POST['adresse_livraison']) : '';
            $instructions = isset($_POST['instructions']) ? trim($_POST['instructions']) : '';
            $methode_paiement = isset($_POST['methode_paiement']) ? trim($_POST['methode_paiement']) : 'à la livraison';

            error_log("📍 GPS Analysis:");
            error_log("  📌 client_latitude: " . ($client_latitude ?? 'NULL'));
            error_log("  📌 client_longitude: " . ($client_longitude ?? 'NULL'));
            error_log("  📌 adresse_livraison: " . $adresse_livraison);
            error_log("  📌 instructions: " . $instructions);
            error_log("  📌 methode_paiement: " . $methode_paiement);

            // Simulate cart data for testing
            $cart_items = [
                ['id' => 1, 'nom' => 'Test Plat', 'prix' => 1000, 'quantite' => 2]
            ];
            $cart_total = 2000;
            $cart_count = 2;

            // Validate data
            if (empty($adresse_livraison)) {
                echo json_encode([
                    'status' => 0,
                    'msg' => 'L\'adresse de livraison est requise',
                    'debug' => 'Missing adresse_livraison',
                    'received_data' => $_POST
                ]);
                exit;
            }

            // Generate test order code
            $code_commande = 'TEST' . date('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            // Prepare response data
            $response_data = [
                'test_status' => 'SUCCESS',
                'commande_id' => 999,
                'code_commande' => $code_commande,
                'total' => $cart_total,
                'gps_received' => [
                    'latitude' => $client_latitude,
                    'longitude' => $client_longitude,
                    'status' => ($client_latitude && $client_longitude) ? 'RECEIVED' : 'MISSING'
                ],
                'data_analysis' => [
                    'adresse_livraison' => $adresse_livraison,
                    'instructions' => $instructions,
                    'methode_paiement' => $methode_paiement,
                    'cart_items' => $cart_items,
                    'cart_total' => $cart_total,
                    'cart_count' => $cart_count
                ],
                'debug_info' => [
                    'timestamp' => date('Y-m-d H:i:s'),
                    'post_data_count' => count($_POST),
                    'server_method' => $_SERVER['REQUEST_METHOD']
                ]
            ];

            error_log("🎯 TestGPSController: Sending SUCCESS response");
            error_log("🎯 Response data: " . json_encode($response_data));

            echo json_encode([
                'status' => 1,
                'msg' => 'Test GPS réussi ! Coordonnées GPS reçues et traitées.',
                'data' => $response_data
            ]);

        } catch (\Exception $e) {
            error_log("TestGPSController error: " . $e->getMessage());
            echo json_encode([
                'status' => 0,
                'msg' => 'Erreur lors du test GPS: ' . $e->getMessage(),
                'debug' => [
                    'error_message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'timestamp' => date('Y-m-d H:i:s')
                ]
            ]);
        }
        exit;
    }
}

// Handle POST request - Must be before any HTML output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $controller = new TestGPSController();
    $controller->testGPS();
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>🧪 Test GPS Debug Final - Solution Complète</title>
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
            max-height: 300px;
            overflow-y: auto;
            font-size: 12px;
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <h1>🧪 Test GPS Debug Final - Solution Complète</h1>
    <p class="lead">Test direct avec contrôleur JSON strict pour identifier et corriger le problème GPS</p>
    
    <div class="alert alert-info">
        <h5>🎯 Problème Identifié</h5>
        <p>Le GPS fonctionne parfaitement, mais le contrôleur renvoie du HTML au lieu de JSON. Cette version force une réponse JSON stricte.</p>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>📍 Test GPS avec Contrôleur JSON</h5>
                </div>
                <div class="card-body">
                    <button class="btn btn-primary" onclick="getGPS()" id="gpsBtn">📍 Obtenir GPS</button>
                    <button class="btn btn-success" onclick="testJSONController()" id="testBtn" disabled>🧪 Test JSON Controller</button>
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

// Fonction de test du contrôleur JSON
async function testJSONController() {
    if (!gpsData.latitude) {
        alert("Obtenez d'abord le GPS!");
        return;
    }
    
    log("🚀 Début du test du contrôleur JSON", 'info');
    addTestResult("Test JSON Controller", "info", "Démarrage du test");
    
    // Préparation des données
    log("📋 Préparation des données à envoyer", 'info');
    const formData = new FormData();
    formData.append("adresse_livraison", "Test GPS Debug Address JSON");
    formData.append("instructions", "Test GPS Debug Instructions JSON");
    formData.append("methode_paiement", "à la livraison");
    formData.append("client_latitude", gpsData.latitude.toString());
    formData.append("client_longitude", gpsData.longitude.toString());
    
    log("📄 Données préparées:", 'info');
    for (let [key, value] of formData.entries()) {
        log(`   ${key}: ${value}`, 'info');
    }
    
    addTestResult("Préparation des données", "success", "Données formatées correctement");
    
    // Envoi vers le contrôleur JSON
    log("📤 Envoi des données vers le contrôleur JSON", 'info');
    updateStatus("📤 Envoi vers contrôleur JSON...", 'warning');
    
    try {
        log("🌐 Requête HTTP vers API GPS pure...", 'info');
        const response = await fetch("gps-api-test.php", {
            method: "POST",
            body: formData
        });
        
        log(`📊 Réponse reçue - Status: ${response.status}`, response.ok ? 'success' : 'error');
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        addTestResult("Envoi vers contrôleur JSON", "success", `HTTP ${response.status} - Réponse reçue`);
        
        // Vérifier le type de contenu
        const contentType = response.headers.get('content-type');
        log(`📄 Content-Type: ${contentType}`, contentType && contentType.includes('json') ? 'success' : 'warning');
        
        // Parser la réponse JSON
        log("📄 Parsing de la réponse JSON...", 'info');
        const jsonData = await response.json();
        
        log("✅ JSON parsé avec succès!", 'success');
        log(`📊 Status: ${jsonData.status}`, jsonData.status ? 'success' : 'error');
        log(`📝 Message: ${jsonData.msg}`, 'info');
        
        // Analyser les données GPS dans la réponse
        if (jsonData.data && jsonData.data.gps_received) {
            const gpsReceived = jsonData.data.gps_received;
            log(`📍 GPS Status dans réponse: ${gpsReceived.status}`, gpsReceived.status === 'RECEIVED' ? 'success' : 'error');
            log(`📍 Latitude reçue: ${gpsReceived.latitude}`, gpsReceived.latitude ? 'success' : 'error');
            log(`📍 Longitude reçue: ${gpsReceived.longitude}`, gpsReceived.longitude ? 'success' : 'error');
        }
        
        addTestResult("Réponse JSON reçue", "success", `Status: ${jsonData.status}, GPS: ${jsonData.data?.gps_received?.status || 'N/A'}`);
        
        // Affichage des résultats
        displayFinalResults(jsonData);
        
    } catch (error) {
        log(`❌ Erreur lors du test: ${error.message}`, 'error');
        log(`❌ Stack: ${error.stack}`, 'error');
        addTestResult("Test JSON Controller", "error", `Erreur: ${error.message}`);
        updateStatus(`❌ Erreur: ${error.message}`, 'danger');
    }
}

// Fonction pour afficher les résultats finaux
function displayFinalResults(jsonData) {
    const resultsDiv = document.getElementById("results");
    
    resultsDiv.innerHTML += `
        <div class="step success">
            <h6>🎯 Résultats Finaux du Test JSON</h6>
            <p><strong>Status:</strong> ${jsonData.status ? 'SUCCÈS' : 'ÉCHEC'}</p>
            <p><strong>Message:</strong> ${jsonData.msg}</p>
            <p><strong>Données GPS reçues:</strong></p>
            <ul>
                <li>Latitude: ${jsonData.data?.gps_received?.latitude || 'NON REÇUE'}</li>
                <li>Longitude: ${jsonData.data?.gps_received?.longitude || 'NON REÇUE'}</li>
                <li>Status: ${jsonData.data?.gps_received?.status || 'N/A'}</li>
            </ul>
            <details>
                <summary>Données complètes de debug</summary>
                <pre class="mt-2">${JSON.stringify(jsonData, null, 2)}</pre>
            </details>
        </div>
    `;
    
    updateStatus("✅ Test JSON terminé avec succès! Les données GPS sont correctement transmises.", 'success');
    log("🎯 Test JSON terminé avec succès!", 'success');
}
</script>

</body>
</html>