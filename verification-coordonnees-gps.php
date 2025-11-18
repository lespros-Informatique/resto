<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification Coordonnées GPS - 5.3536000, -4.0012000</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" rel="stylesheet" />
    <style>
        #map {
            height: 400px;
            border-radius: 10px;
            border: 2px solid #007bff;
        }
        .coordinates-display {
            font-family: 'Courier New', monospace;
            font-size: 1.1em;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
        }
        .location-info {
            background-color: #e8f4fd;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">
                        <i class="fas fa-map-marker-alt"></i> Localisation GPS - 5.3536000, -4.0012000
                    </h3>
                </div>
                <div class="card-body">
                    
                    <!-- Coordonnées -->
                    <div class="coordinates-display mb-4">
                        <h5><i class="fas fa-crosshairs"></i> Coordonnées GPS</h5>
                        <strong>Latitude:</strong> 5.3536000°<br>
                        <strong>Longitude:</strong> -4.0012000°<br>
                        <strong>Format:</strong> Degrés décimaux
                    </div>

                    <!-- Carte -->
                    <div id="map" class="mb-4"></div>

                    <!-- Informations de localisation -->
                    <div class="location-info">
                        <h5><i class="fas fa-info-circle text-info"></i> Informations de Localisation</h5>
                        
                        <div id="location-details">
                            <p><strong>País:</strong> Côte d'Ivoire</p>
                            <p><strong>Région:</strong> District d'Abidjan</p>
                            <p><strong>Zone:</strong> Abidjan Centre</p>
                            <p><strong>Quartier approximatif:</strong> Plateau/Centre ville</p>
                            <p><strong>Distance de la côte:</strong> ~10 km à l'intérieur des terres</p>
                        </div>

                        <!-- Détails géographiques -->
                        <div id="geographic-details">
                            <h6><i class="fas fa-globe"></i> Détails Géographiques</h6>
                            <ul>
                                <li><strong>Hémisphère:</strong> Nord (latitude positive)</li>
                                <li><strong>Méridien:</strong> Ouest (longitude négative)</li>
                                <li><strong>Continent:</strong> Afrique</li>
                                <li><strong>Pays:</strong> Côte d'Ivoire (Côte d'Azur)</li>
                                <li><strong>Capitale:</strong> Yamoussoukro (administrative), Abidjan (économique)</li>
                            </ul>
                        </div>

                        <!-- Précision GPS -->
                        <div id="gps-accuracy">
                            <h6><i class="fas fa-bullseye"></i> Précision GPS</h6>
                            <p>Ces coordonnées correspondent à une position dans le centre d'Abidjan, probablement dans le quartier du Plateau (centre des affaires) ou dans les zones résidentielles adjacentes.</p>
                            
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> <strong>Attention:</strong> Si ces coordonnées ne correspondent pas à l'adresse de livraison réelle, il peut y avoir un problème de récupération GPS ou de géolocalisation.
                            </div>
                        </div>

                        <!-- Solutions possibles -->
                        <div id="solutions">
                            <h6><i class="fas fa-tools"></i> Solutions Possibles</h6>
                            <ul>
                                <li><strong>Si GPS incorrect:</strong> Utiliser la carte interactive pour corriger manuellement</li>
                                <li><strong>Si permission refusée:</strong> Demander l'autorisation de géolocalisation</li>
                                <li><strong>Si position approximative:</strong> Permettre la saisie manuelle de l'adresse</li>
                                <li><strong>Si problème persistant:</strong> Vérifier les paramètres de localisation de l'appareil</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Test de géolocalisation -->
                    <div class="mt-4">
                        <h5><i class="fas fa-satellite-dish"></i> Test de Géolocalisation</h5>
                        <button class="btn btn-primary" onclick="testCurrentGPS()">
                            <i class="fas fa-location-arrow"></i> Obtenir ma position actuelle
                        </button>
                        
                        <div id="current-position" class="mt-3" style="display: none;">
                            <div class="alert alert-success">
                                <h6><i class="fas fa-check-circle"></i> Position Actuelle Détectée</h6>
                                <div id="current-coords"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Recommandations -->
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-lightbulb"></i> Recommandations
                    </h5>
                </div>
                <div class="card-body">
                    <ol>
                        <li><strong>Vérifier la précision:</strong> S'assurer que la position GPS correspond à l'adresse de livraison</li>
                        <li><strong>Permettre la correction:</strong> Offrir la possibilité de corriger manuellement sur une carte</li>
                        <li><strong>Valider l'adresse:</strong> Demander confirmation de l'adresse avant validation de la commande</li>
                        <li><strong>GPS de secours:</strong> Prévoir des alternatives si le GPS ne fonctionne pas correctement</li>
                    </ol>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script>
let map;

// Initialiser la carte
function initMap() {
    const coords = [5.3536000, -4.0012000];
    
    map = L.map('map').setView(coords, 15);
    
    // Ajouter le fond de carte
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Ajouter un marqueur
    const marker = L.marker(coords).addTo(map);
    marker.bindPopup(`
        <strong>Coordonnées GPS</strong><br>
        Lat: ${coords[0]}<br>
        Lng: ${coords[1]}<br>
        <small>Abidjan, Côte d'Ivoire</small>
    `).openPopup();
    
    // Ajouter un cercle de précision approximatif
    L.circle(coords, {
        color: 'blue',
        fillColor: '#30a2ff',
        fillOpacity: 0.2,
        radius: 100 // 100m de précision approximative
    }).addTo(map);
}

// Tester la géolocalisation actuelle
function testCurrentGPS() {
    const button = event.target;
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Recherche...';
    
    if (!navigator.geolocation) {
        alert('Géolocalisation non supportée par ce navigateur');
        button.disabled = false;
        button.innerHTML = '<i class="fas fa-location-arrow"></i> Obtenir ma position actuelle';
        return;
    }
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            const currentLat = position.coords.latitude;
            const currentLng = position.coords.longitude;
            const accuracy = Math.round(position.coords.accuracy);
            
            document.getElementById('current-position').style.display = 'block';
            document.getElementById('current-coords').innerHTML = `
                <strong>Latitude:</strong> ${currentLat.toFixed(6)}°<br>
                <strong>Longitude:</strong> ${currentLng.toFixed(6)}°<br>
                <strong>Précision:</strong> ±${accuracy}m<br>
                <strong>Distance de la position de référence:</strong> ${calculateDistance(5.3536000, -4.0012000, currentLat, currentLng).toFixed(2)} km
            `;
            
            // Centrer la carte sur la position actuelle
            map.setView([currentLat, currentLng], 15);
            
            // Ajouter un marqueur pour la position actuelle
            L.marker([currentLat, currentLng], {
                icon: L.icon({
                    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                })
            }).addTo(map).bindPopup('Ma position actuelle').openPopup();
            
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-location-arrow"></i> Obtenir ma position actuelle';
        },
        function(error) {
            let errorMsg = 'Erreur de géolocalisation: ';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    errorMsg += 'Permission refusée';
                    break;
                case error.POSITION_UNAVAILABLE:
                    errorMsg += 'Position indisponible';
                    break;
                case error.TIMEOUT:
                    errorMsg += 'Timeout';
                    break;
                default:
                    errorMsg += 'Erreur inconnue';
                    break;
            }
            
            alert(errorMsg);
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-location-arrow"></i> Obtenir ma position actuelle';
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 60000
        }
    );
}

// Calculer la distance entre deux points GPS (formule de Haversine)
function calculateDistance(lat1, lng1, lat2, lng2) {
    const R = 6371; // Rayon de la Terre en km
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
              Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
              Math.sin(dLng/2) * Math.sin(dLng/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c;
}

// Initialiser la carte au chargement
document.addEventListener('DOMContentLoaded', function() {
    initMap();
});
</script>

</body>
</html>