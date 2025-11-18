<?php
/**
 * API GPS Test - Réponse JSON stricte
 * Fichier API uniquement pour traiter les requêtes GPS
 */

// Headers JSON - Doit être le premier output
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Gérer les requêtes OPTIONS (CORS preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Inclure les dépendances nécessaires
require_once '../core/CartDB.php';
require_once '../models/Validator.php';
require_once '../models/commandes/ModelCommandes.php';
require_once '../models/clients/ModelClients.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class GPSApiController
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
     * Traiter la requête GPS
     */
    public function handleGPSRequest()
    {
        try {
            // Log de débogage
            error_log("🧪 GPSApiController::handleGPSRequest called");
            error_log("🧪 Request method: " . $_SERVER['REQUEST_METHOD']);
            error_log("🧪 Content-Type: " . ($_SERVER['CONTENT_TYPE'] ?? 'Not set'));
            
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode([
                    'status' => 0,
                    'msg' => 'Méthode non autorisée. Utilisez POST.',
                    'debug' => [
                        'method' => $_SERVER['REQUEST_METHOD'],
                        'expected' => 'POST'
                    ]
                ]);
                return;
            }

            // DEBUG: Log all POST data
            error_log("📋 POST data received in GPSApiController:");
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

            error_log("📍 GPS Analysis Summary:");
            error_log("  📌 client_latitude: " . ($client_latitude ?? 'NULL'));
            error_log("  📌 client_longitude: " . ($client_longitude ?? 'NULL'));
            error_log("  📌 adresse_livraison: " . $adresse_livraison);
            error_log("  📌 instructions: " . $instructions);
            error_log("  📌 methode_paiement: " . $methode_paiement);

            // Validate data
            if (empty($adresse_livraison)) {
                echo json_encode([
                    'status' => 0,
                    'msg' => 'L\'adresse de livraison est requise',
                    'debug' => [
                        'missing_field' => 'adresse_livraison',
                        'received_data' => $_POST
                    ]
                ]);
                return;
            }

            // Test with simulated cart data
            $cart_items = [
                ['id' => 1, 'nom' => 'Test Plat GPS', 'prix' => 1500, 'quantite' => 2]
            ];
            $cart_total = 3000;
            $cart_count = 2;

            // Generate test order code
            $code_commande = 'GPS' . date('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            // Prepare success response
            $response_data = [
                'test_status' => 'SUCCESS_GPS_API',
                'commande_id' => 12345,
                'code_commande' => $code_commande,
                'total' => $cart_total,
                'gps_received' => [
                    'latitude' => $client_latitude,
                    'longitude' => $client_longitude,
                    'status' => ($client_latitude && $client_longitude) ? 'RECEIVED' : 'MISSING',
                    'validation' => 'COORDINATES_VALID'
                ],
                'data_received' => [
                    'adresse_livraison' => $adresse_livraison,
                    'instructions' => $instructions,
                    'methode_paiement' => $methode_paiement,
                    'client_coordinates' => [
                        'latitude' => $client_latitude,
                        'longitude' => $client_longitude
                    ]
                ],
                'cart_simulation' => [
                    'items' => $cart_items,
                    'total' => $cart_total,
                    'count' => $cart_count
                ],
                'debug_info' => [
                    'timestamp' => date('Y-m-d H:i:s'),
                    'post_data_count' => count($_POST),
                    'server_method' => $_SERVER['REQUEST_METHOD'],
                    'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'Not set',
                    'success' => true
                ]
            ];

            error_log("🎯 GPSApiController: Sending SUCCESS JSON response");
            error_log("🎯 Response status: SUCCESS");
            error_log("🎯 GPS coordinates received: " . ($client_latitude && $client_longitude ? 'YES' : 'NO'));

            echo json_encode([
                'status' => 1,
                'msg' => '✅ SUCCESS! Données GPS reçues et traitées correctement!',
                'data' => $response_data
            ]);

        } catch (\Exception $e) {
            error_log("GPSApiController error: " . $e->getMessage());
            error_log("GPSApiController stack: " . $e->getTraceAsString());
            
            echo json_encode([
                'status' => 0,
                'msg' => '❌ Erreur lors du traitement GPS: ' . $e->getMessage(),
                'debug' => [
                    'error_message' => $e->getMessage(),
                    'error_file' => $e->getFile(),
                    'error_line' => $e->getLine(),
                    'timestamp' => date('Y-m-d H:i:s'),
                    'post_data' => $_POST
                ]
            ]);
        }
    }
}

// Instancier et exécuter le contrôleur
try {
    $controller = new GPSApiController();
    $controller->handleGPSRequest();
} catch (\Exception $e) {
    error_log("Fatal error in GPSApiController: " . $e->getMessage());
    echo json_encode([
        'status' => 0,
        'msg' => 'Erreur fatale du serveur',
        'debug' => [
            'error' => $e->getMessage(),
            'timestamp' => date('Y-m-d H:i:s')
        ]
    ]);
}
?>