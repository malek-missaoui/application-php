<?php
session_start();

$host = 'localhost';
$dbname = 'hopital_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Fonction de vérification d'authentification
function verifierAuth($type_requis = null) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
    
    if ($type_requis && $_SESSION['user_type'] != $type_requis) {
        header('Location: login.php');
        exit();
    }
    
    return true;
}
?>