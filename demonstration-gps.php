<?php
/**
 * Démonstration du système GPS intégré
 * Exemple d'utilisation de la récupération GPS en temps réel
 */

require_once 'config/config.php';

echo '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Démonstration GPS - Restaurant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="alert alert-success">
                <h4><i class="fas fa-check-circle"></i> Système GPS Implémenté avec Succès !</h4>
                <p>Votre restaurant dispose maintenant d\'un système complet de suivi GPS en temps réel.</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h5><i class="fas fa-satellite-dish"></i> Fonctionnalités GPS</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="fas fa-map-marker-alt text-primary"></i>
                            <strong>Récupération GPS automatique</strong><br>
                            <small class="text-muted">Récupère automatiquement la position lors du checkout</small>
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-cloud-upload-alt text-success"></i>
                            <strong>Enregistrement en temps réel</strong><br>
                            <small class="text-muted">Stocke les coordonnées dans la base de données</small>
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-route text-warning"></i>
                            <strong>Suivi de livraison</strong><br>
                            <small class="text-muted">Mise à jour continue pendant la livraison</small>
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-exclamation-triangle text-danger"></i>
                            <strong>Gestion d\'erreurs</strong><br>
                            <small class="text-muted">Gère les permissions et erreurs GPS</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-code"></i> Code Implémenté</h5>
                </div>
                <div class="card-body">
                    <h6>Fichiers Modifiés/Ajoutés :</h6>
                    <ul>
                        <li><code>controllers/commandes/CommandesController.php</code><br>
                            <small>Ajout de updateLocation(), getTracking(), enableGPSTracking()</small>
                        </li>
                        <li><code>models/commandes/ModelCommandes.php</code><br>
                            <small>Ajout de getPdo() et amélioration addSuiviLivraison()</small>
                        </li>
                        <li><code>public/assets/js/gps-tracking.js</code><br>
                            <small>Nouveau - Système complet de récupération GPS</small>
                        </li>
                        <li><code>views/menu/panier.php</code><br>
                            <small>Intégration GPS dans le processus de commande</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5><i class="fas fa-play"></i> Comment Utiliser</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h6>1. Côté Client</h6>
                            <p>Lors du passage de commande, le système demande automatiquement l\'autorisation GPS et récupère la position.</p>
                        </div>
                        <div class="col-md-4">
                            <h6>2. Côté Serveur</h6>
                            <p>Les coordonnées sont automatiquement stockées dans la table <code>suivi_livraison</code> avec un enregistrement par mise à jour.</p>
                        </div>
                        <div class="col-md-4">
                            <h6>3. Suivi Temps Réel</h6>
                            <p>Les livreurs peuvent mettre à jour leur position via l\'endpoint <code>/commandes/updateLocation</code>.</p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h6>Endpoints GPS Disponibles :</h6>
                    <ul>
                        <li><strong>POST /commandes/createFromCart</strong> - Crée une commande avec GPS client</li>
                        <li><strong>POST /commandes/updateLocation</strong> - Met à jour la position GPS d\'une commande</li>
                        <li><strong>GET /commandes/getTracking/{id}</strong> - Récupère le suivi d\'une commande</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5><i class="fas fa-bug"></i> Tests et Débogage</h5>
                </div>
                <div class="card-body">
                    <p>Fichiers de test disponibles :</p>
                    <ul>
                        <li><a href="test-gps.php" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-satellite-dish"></i> Page de Test GPS
                        </a> - Test interactif du système GPS</li>
                    </ul>
                    
                    <h6>Logs de Débogage :</h6>
                    <p>Le système utilise <code>error_log()</code> pour enregistrer les événements GPS :</p>
                    <ul>
                        <li><code>📍 GPS activé - Commande: {id}</code></li>
                        <li><code>✅ GPS mis à jour - Commande: {id}, Lat: {lat}, Lng: {lng}</code></li>
                        <li><code>📍 addSuiviLivraison - Commande: {id}</code></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
// Animation et effets visuels
document.addEventListener("DOMContentLoaded", function() {
    // Animation des cartes
    const cards = document.querySelectorAll(".card");
    cards.forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transform = "translateY(20px)";
        setTimeout(() => {
            card.style.transition = "all 0.5s ease";
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
        }, index * 200);
    });
    
    // Message de confirmation
    setTimeout(() => {
        Swal.fire({
            icon: "success",
            title: "Système GPS Opérationnel !",
            text: "Votre restaurant dispose maintenant d\'un système de suivi GPS complet.",
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: "top-end"
        });
    }, 1000);
});
</script>

</body>
</html>';