<?php

require_once '../core/CartDB.php';

class MenuController
{
    private $plats;

    public function __construct()
    {
        $this->plats = new ModelPlats();
    }

    public function index()
    {
        // Get all dishes without pagination
        $plats = $this->plats->getAllPlats();
        $categories = $this->plats->getCategories();
        
        require_once '../views/menu/menu.php';
    }
    
    /**
     * AJAX method for loading more dishes (optional)
     */
    public function loadMore($page = 1, $limit = 9)
    {
        header('Content-Type: application/json');
        try {
            $allPlats = $this->plats->getAllPlats();
            $totalPlats = count($allPlats);
            
            $offset = ($page - 1) * $limit;
            $plats = array_slice($allPlats, $offset, $limit);
            $hasMore = ($offset + $limit) < $totalPlats;
            
            echo json_encode([
                'success' => true,
                'plats' => $plats,
                'hasMore' => $hasMore,
                'currentPage' => $page,
                'total' => $totalPlats,
                'totalPages' => ceil($totalPlats / $limit)
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Erreur lors du chargement des plats'
            ]);
        }
        exit;
    }

    /**
     * Display the cart/panier contents
     */
    public function panier()
    {
        // Get cart details from database
        $cart_items = CartDB::getCartDetails();
        $cart_count = CartDB::getItemCount();
        $cart_total = CartDB::getCartTotal();
        
        // Get detailed plat information for items in cart
        $cart_details = [];
        if (!empty($cart_items)) {
            foreach ($cart_items as $item) {
                $plat = $this->plats->getPlatById($item['id']);
                if ($plat) {
                    $cart_details[] = array_merge($item, [
                        'prix_total' => $item['prix'] * $item['quantite'],
                        'categorie_nom' => $plat['categorie_nom']
                    ]);
                }
            }
        }

        // Include the panier view
        require_once '../views/menu/panier.php';
    }
}