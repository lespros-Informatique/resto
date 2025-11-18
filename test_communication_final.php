<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Communication PHP → Node.js</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background: #f8f9fa; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .test-section { margin: 20px 0; padding: 15px; border-radius: 8px; }
        .success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
        .error { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }
        .info { background: #d1ecf1; border: 1px solid #bee5eb; color: #0c5460; }
        .warning { background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; }
        .test-button { background: #007bff; color: white; border: none; padding: 12px 24px; border-radius: 5px; cursor: pointer; font-size: 16px; margin: 10px 5px; }
        .test-button:hover { background: #0056b3; }
        .result { margin: 15px 0; padding: 10px; border-radius: 5px; background: #f8f9fa; font-family: monospace; }
        pre { background: #e9ecef; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Test Communication PHP → Node.js</h1>
        <p>Ce test valide que votre serveur Node.js reçoit bien les notifications de nouvelles commandes.</p>
        
        <div class="test-section info">
            <h3>📊 État du Serveur Node.js</h3>
            <div id="serverStatus">⏳ Vérification en cours...</div>
        </div>

        <div class="test-section">
            <h3>🔔 Test de Notification</h3>
            <button class="test-button" onclick="testNotification()">📤 Envoyer Notification Test</button>
            <button class="test-button" onclick="testMultipleNotifications()">📨 Envoyer 3 Notifications</button>
            <div id="testResult" class="result" style="display: none;"></div>
        </div>

        <div class="test-section warning">
            <h3>📋 Instructions</h3>
            <ol>
                <li><strong>Vérifiez la console Node.js</strong> - Vous devriez voir des logs "Nouvelle commande" quand vous cliquez sur les boutons ci-dessus</li>
                <li><strong>Testez une vraie commande</strong> - Utilisez votre application normale pour créer une commande</li>
                <li><strong>Vérifiez l'interface admin</strong> - Assurez-vous que votre interface admin écoute l'événement 'nouvelle_commande'</li>
            </ol>
        </div>

        <div class="test-section success">
            <h3>✅ Ce qui a été corrigé</h3>
            <ul>
                <li><strong>URL de connexion</strong> - Ajout de l'URL complète du serveur Node.js</li>
                <li><strong>Logs de debug</strong> - Ajout de logs détaillés pour traquer les problèmes</li>
                <li><strong>Gestion d'erreurs</strong> - Meilleure gestion des erreurs cURL</li>
                <li><strong>Timeout</strong> - Ajout d'un timeout pour éviter les blocages</li>
            </ul>
        </div>
    </div>

    <script>
        // Test de connectivité au serveur Node.js
        fetch('http://localhost:8080/')
            .then(response => {
                if (response.ok) {
                    document.getElementById('serverStatus').innerHTML = '✅ Le serveur Node.js est en cours d\'exécution sur le port 8080';
                } else {
                    document.getElementById('serverStatus').innerHTML = '⚠️ Serveur Node.js répond avec une erreur (ce peut être normal)';
                }
            })
            .catch(() => {
                document.getElementById('serverStatus').innerHTML = '❌ Impossible de contacter le serveur Node.js sur le port 8080';
            });

        function showResult(message, isSuccess = false) {
            const resultDiv = document.getElementById('testResult');
            resultDiv.style.display = 'block';
            resultDiv.style.background = isSuccess ? '#d4edda' : '#f8d7da';
            resultDiv.style.color = isSuccess ? '#155724' : '#721c24';
            resultDiv.innerHTML = `<strong>${isSuccess ? '✅' : '❌'} ${message}</strong>`;
        }

        function testNotification() {
            const orderId = 'TEST-' + Date.now();
            const payload = JSON.stringify({order_id: orderId});
            
            fetch('http://localhost:8080/resto/commandes/createFromCart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Content-Length': payload.length
                },
                body: payload
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'ok') {
                    showResult(`Notification envoyée avec succès pour l'ordre: ${orderId}`, true);
                } else {
                    showResult('Réponse inattendue du serveur');
                }
            })
            .catch(error => {
                showResult(`Erreur lors de l'envoi: ${error.message}`);
            });
        }

        function testMultipleNotifications() {
            let count = 0;
            const interval = setInterval(() => {
                if (count >= 3) {
                    clearInterval(interval);
                    return;
                }
                testNotification();
                count++;
            }, 1000);
        }
    </script>
</body>
</html>