<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    echo json_encode([]);
    exit();
}

// Compter les RDV en attente
$stmt = $pdo->query("SELECT COUNT(*) as rdv_en_attente FROM rendez_vous WHERE statut = 'en_attente'");
$rdv_en_attente = $stmt->fetch()['rdv_en_attente'];

echo json_encode([
    'rdv_en_attente' => $rdv_en_attente
]);
?>