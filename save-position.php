<?php
/**
 * Sauvegarde des coordonnées GPS
 * Endpoint pour recevoir et traiter les données GPS du frontend
 */

// Démarrer la session si nécessaire
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Headers pour CORS et JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Gestion des requêtes OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    // Récupérer les données JSON
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    // Vérifier que les données sont valides
    if (!$data || !isset($data['latitude']) || !isset($data['longitude'])) {
        throw new Exception('Données GPS manquantes');
    }
    
    $latitude = floatval($data['latitude']);
    $longitude = floatval($data['longitude']);
    $accuracy = isset($data['accuracy']) ? intval($data['accuracy']) : null;
    $timestamp = isset($data['timestamp']) ? $data['timestamp'] : date('Y-m-d H:i:s');
    $action = isset($data['action']) ? $data['action'] : 'save_gps_position';
    
    // Validation des coordonnées
    if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
        throw new Exception('Coordonnées GPS invalides');
    }
    
    // Log des données GPS
    error_log("📍 GPS Sauvegarde - Action: $action");
    error_log("📍 Latitude: $latitude, Longitude: $longitude");
    error_log("📍 Précision: " . ($accuracy ? "±${accuracy}m" : "N/A"));
    error_log("📍 Timestamp: $timestamp");
    
    // Vérifier si c'est une demande de sauvegarde ou de test
    if ($action === 'save_gps_position') {
        // Sauvegarder en session pour utilisation ultérieure
        $_SESSION['gps_data'] = [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'accuracy' => $accuracy,
            'timestamp' => $timestamp,
            'saved_at' => date('Y-m-d H:i:s')
        ];
        
        // Optionnel: Sauvegarder en base de données si nécessaire
        // saveGPStoDatabase($latitude, $longitude, $accuracy, $timestamp);
        
        // Réponse de succès
        echo json_encode([
            'success' => true,
            'message' => 'Coordonnées GPS sauvegardées avec succès',
            'data' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'accuracy' => $accuracy,
                'timestamp' => $timestamp
            ]
        ]);
        
    } elseif ($action === 'test_gps') {
        // Test simple des coordonnées
        $distance = calculateDistanceFromAbidjan($latitude, $longitude);
        
        echo json_encode([
            'success' => true,
            'message' => 'Test GPS effectué',
            'data' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'distance_from_abidjan' => round($distance, 2) . ' km',
                'zone' => determineZone($latitude, $longitude)
            ]
        ]);
        
    } else {
        throw new Exception('Action non reconnue: ' . $action);
    }
    
} catch (Exception $e) {
    error_log("❌ Erreur GPS: " . $e->getMessage());
    
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

/**
 * Calculer la distance depuis Abidjan
 */
function calculateDistanceFromAbidjan($lat, $lng) {
    $abidjan_lat = 5.3599;
    $abidjan_lng = -4.0083;
    
    $R = 6371; // Rayon de la Terre en km
    $dLat = ($lat - $abidjan_lat) * M_PI / 180;
    $dLng = ($lng - $abidjan_lng) * M_PI / 180;
    $a = sin($dLat/2) * sin($dLat/2) +
         cos($abidjan_lat * M_PI / 180) * cos($lat * M_PI / 180) *
         sin($dLng/2) * sin($dLng/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $R * $c;
}

/**
 * Déterminer la zone géographique
 */
function determineZone($lat, $lng) {
    $distance = calculateDistanceFromAbidjan($lat, $lng);
    
    if ($distance < 50) {
        return 'Zone Abidjan';
    } elseif ($distance > 250 && $lat > 7.0) {
        return 'Zone Bouaké probable';
    } else {
        return 'Autre zone';
    }
}

/**
 * Optionnel: Sauvegarder en base de données
 */
function saveGPStoDatabase($latitude, $longitude, $accuracy, $timestamp) {
    try {
        // Connexion à la base de données (adapter selon votre config)
        // $pdo = new PDO('mysql:host=localhost;dbname=restaurant', $username, $password);
        
        // Exemple de sauvegarde dans une table gps_positions
        // $sql = "INSERT INTO gps_positions (latitude, longitude, accuracy, created_at) VALUES (?, ?, ?, ?)";
        // $stmt = $pdo->prepare($sql);
        // $stmt->execute([$latitude, $longitude, $accuracy, $timestamp]);
        
    } catch (Exception $e) {
        error_log("Erreur sauvegarde GPS BDD: " . $e->getMessage());
    }
}
?>