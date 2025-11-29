<?php
echo "<h1>TEST CONFIG</h1>";

// Test de connexion directe
try {
    $pdo = new PDO("mysql:host=localhost;dbname=hopital_db", "root", "");
    echo "<p style='color: green;'>✅ Connexion DB réussie</p>";
    
    // Tester une requête simple
    $stmt = $pdo->query("SELECT nom FROM utilisateurs LIMIT 1");
    $user = $stmt->fetch();
    echo "<p>Premier utilisateur: " . $user['nom'] . "</p>";
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
}
?>