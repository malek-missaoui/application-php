<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'medecin') {
    echo json_encode([]);
    exit();
}

$stmt = $pdo->query("SELECT id, nom, email FROM utilisateurs WHERE type_utilisateur = 'patient'");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>