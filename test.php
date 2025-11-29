<?php
echo "<h1 style='color: green;'>✅ SUCCÈS ! PHP fonctionne</h1>";
echo "<p>Version PHP : " . phpversion() . "</p>";

// Test de la base de données
try {
    $pdo = new PDO("mysql:host=localhost;dbname=hopital_db", "root", "");
    echo "<p style='color: green;'>✅ Connexion à la base de données réussie</p>";
    
    // Compter les utilisateurs
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM utilisateurs");
    $result = $stmt->fetch();
    echo "<p>Utilisateurs dans la base : " . $result['total'] . "</p>";
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Erreur base de données : " . $e->getMessage() . "</p>";
    echo "<p>Assurez-vous que :</p>";
    echo "<ul>";
    echo "<li>MySQL est démarré dans XAMPP</li>";
    echo "<li>La base 'hopital_db' existe</li>";
    echo "<li>Les tables ont été créées</li>";
    echo "</ul>";
}

// Test des sessions
session_start();
$_SESSION['test'] = 'Session OK';
echo "<p>Sessions : ✅ Fonctionnent</p>";
?>