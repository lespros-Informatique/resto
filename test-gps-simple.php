<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test GPS Simple - Récupération Automatique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gps-card {
            border: 2px solid #e3f2fd;
            border-radius: 15px;
            transition: all 0.3s ease;
        }
        .gps-card.success {
            border-color: #28a745;
            background-color: #f8fff9;
        }
        .gps-card.error {
            border-color: #dc3545;
            background-color: #fff8f8;
        }
        .gps-status {
            font-size: 1.2em;
            font-weight: 500;
        }
        .coordinates {
            font-family: 'Courier New', monospace;
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
            margin-top: 10px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card gps-card" id="gpsCard">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">
                        <i class="fas fa-satellite-dish"></i> Test GPS Simple
                    </h3>
                </div>
                <div class="card-body">
                    
                    <!-- GPS Status -->
                    <div class="alert alert-info" id="gps-status">
                        <i class="fas fa-spinner fa-spin"></i> Initialisation GPS...
                    </div>

                    <!-- Coordinates Display -->
                    <div id="coordinates-display" style="display: none;">
                        <h5><i class="fas fa-map-marker-alt text-success"></i> Coordonnées GPS</h5>
                        <div class="coordinates" id="coordinates-content"></div>
                        
                        <div class="mt-3">
                            <button class="btn btn-outline-primary" onclick="refreshGPS()">
                                <i class="fas fa-refresh"></i> Actualiser GPS
                            </button>
                            
                            <button class="btn btn-outline-success" onclick="testOrderWithGPS()">
                                <i class="fas fa-shopping-cart"></i> Tester Commande avec GPS
                            </button>
                        </div>
                    </div>

                    <!-- Order Test Result -->
                    <div id="order-test-result" style="display: none;">
                        <h5><i class="fas fa-check-circle text-success"></i> Test de Commande</h5>
                        <div class="alert alert-success">
                            <strong>GPS prêt pour la commande !</strong><br>
                            Les coordonnées GPS ont été récupérées automatiquement et sont prêtes à être envoyées avec la commande.
                        </div>
                        <div class="coordinates" id="test-order-data"></div>
                    </div>

                    <!-- Error Display -->
                    <div id="error-display" style="display: none;">
                        <h5><i class="fas fa-exclamation-triangle text-danger"></i> Erreur GPS</h5>
                        <div class="alert alert-danger" id="error-message"></div>
                    </div>

                </div>
            </div>
            
            <!-- Instructions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-info-circle"></i> Instructions</h5>
                </div>
                <div class="card-body">
                    <ol>
                        <li>Autorisez l'accès à la géolocalisation lorsque le navigateur le demande</li>
                        <li>Les coordonnées GPS seront récupérées automatiquement</li>
                        <li>Utilisez le bouton "Tester Commande avec GPS" pour vérifier l'intégration</li>
                        <li>Les coordonnées peuvent être utilisées directement dans vos commandes</li>
                    </ol>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- GPS Simple Script -->
<script src="assets/js/gps-simple.js"></script>

<script>
let gpsTest = {
    coordinates: null,
    isReady: false
};

/**
 * Update GPS status in UI
 */
function updateGPSStatus(message, type = 'info', showCoordinates = false) {
    const statusElement = document.getElementById('gps-status');
    const card = document.getElementById('gpsCard');
    const coordDisplay = document.getElementById('coordinates-display');
    const errorDisplay = document.getElementById('error-display');
    
    // Hide all displays
    coordDisplay.style.display = 'none';
    errorDisplay.style.display = 'none';
    
    // Update status
    const iconClass = type === 'success' ? 'fas fa-check-circle' : 
                     type === 'error' ? 'fas fa-exclamation-triangle' : 
                     'fas fa-spinner fa-spin';
    
    const alertClass = type === 'success' ? 'alert-success' : 
                      type === 'error' ? 'alert-danger' : 
                      'alert-info';
    
    statusElement.className = `alert ${alertClass}`;
    statusElement.innerHTML = `<i class="${iconClass}"></i> ${message}`;
    
    // Update card style
    card.className = `card gps-card ${type === 'success' ? 'success' : type === 'error' ? 'error' : ''}`;
    
    if (showCoordinates && gpsTest.coordinates) {
        coordDisplay.style.display = 'block';
        updateCoordinatesDisplay();
    }
    
    if (type === 'error') {
        errorDisplay.style.display = 'block';
        document.getElementById('error-message').innerText = message;
    }
}

/**
 * Update coordinates display
 */
function updateCoordinatesDisplay() {
    if (!gpsTest.coordinates) return;
    
    const coordContent = document.getElementById('coordinates-content');
    coordContent.innerHTML = `
        <strong>Latitude:</strong> ${gpsTest.coordinates.latitude}<br>
        <strong>Longitude:</strong> ${gpsTest.coordinates.longitude}<br>
        <strong>Précision:</strong> ±${gpsTest.coordinates.accuracy}m<br>
        <strong>Mis à jour:</strong> ${gpsTest.coordinates.timestamp}
    `;
}

/**
 * Refresh GPS position
 */
async function refreshGPS() {
    updateGPSStatus('Actualisation en cours...', 'info');
    
    try {
        const coords = await window.gpsSimple.refresh();
        if (coords) {
            gpsTest.coordinates = coords;
            gpsTest.isReady = true;
            updateGPSStatus('GPS actualisé avec succès', 'success', true);
        }
    } catch (error) {
        updateGPSStatus('Erreur lors de l\'actualisation: ' + error.message, 'error');
    }
}

/**
 * Test order with GPS
 */
function testOrderWithGPS() {
    const coords = window.getGPSForOrder();
    
    if (coords && coords.client_latitude && coords.client_longitude) {
        // Show success
        document.getElementById('order-test-result').style.display = 'block';
        document.getElementById('test-order-data').innerHTML = `
            <strong>Données GPS pour la commande:</strong><br>
            client_latitude: ${coords.client_latitude}<br>
            client_longitude: ${coords.client_longitude}<br>
            <br><strong>✅ Prêt pour l'envoi au serveur !</strong>
        `;
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            document.getElementById('order-test-result').style.display = 'none';
        }, 5000);
        
    } else {
        updateGPSStatus('GPS non disponible pour la commande', 'error');
    }
}

/**
 * Initialize GPS test when page loads
 */
document.addEventListener('DOMContentLoaded', async function() {
    console.log('🚀 Initialisation du test GPS Simple...');
    
    // Wait for GPS Simple to initialize
    setTimeout(async () => {
        try {
            const coords = window.gpsSimple.getCoordinates();
            
            if (coords) {
                gpsTest.coordinates = coords;
                gpsTest.isReady = true;
                updateGPSStatus('GPS initialisé avec succès', 'success', true);
            } else {
                // Try to get fresh coordinates
                updateGPSStatus('Récupération des coordonnées GPS...', 'info');
                
                try {
                    const freshCoords = await window.gpsSimple.refresh();
                    if (freshCoords) {
                        gpsTest.coordinates = freshCoords;
                        gpsTest.isReady = true;
                        updateGPSStatus('GPS initialisé avec succès', 'success', true);
                    }
                } catch (error) {
                    updateGPSStatus('Erreur GPS: ' + error.message, 'error');
                }
            }
            
        } catch (error) {
            updateGPSStatus('Erreur d\'initialisation: ' + error.message, 'error');
        }
    }, 1000);
});
</script>

</body>
</html>