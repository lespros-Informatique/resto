<?php
// Test direct de la fonction PHP

// Simuler l'appel de la fonction Validator::notifyNodeNewOrder
$orderId = 'TEST-ORDER-123';

echo "🔔 Test de notification d'ordre: $orderId\n";
echo "================================================\n\n";

// Appel de la fonction avec debug
$payload = json_encode(["order_id" => $orderId]);

echo "📦 Payload JSON: $payload\n";
echo "🔗 URL cible: http://localhost:8080/resto/commandes/createFromCart\n\n";

$ch = curl_init("http://localhost:8080/resto/commandes/createFromCart");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Content-Length: " . strlen($payload)
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10); // 10 second timeout

echo "⏳ Exécution de la requête...\n";
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

echo "📡 Code de réponse HTTP: $httpCode\n";
echo "📡 Erreur cURL: " . ($curlError ?: "Aucune") . "\n";
echo "📡 Réponse reçue: $response\n";

if ($httpCode === 200 && !$curlError) {
    echo "✅ ✅ ✅ COMMUNICATION RÉUSSIE! ✅ ✅ ✅\n";
    echo "🎉 Le serveur Node.js reçoit bien les notifications!\n";
} else {
    echo "❌ ❌ ❌ ÉCHEC DE LA COMMUNICATION ❌ ❌ ❌\n";
}

curl_close($ch);
?>