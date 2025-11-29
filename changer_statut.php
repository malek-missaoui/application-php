<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'medecin') {
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rdv_id = $_POST['rdv_id'];
    $statut = $_POST['statut'];
    
    $stmt = $pdo->prepare("UPDATE rendez_vous SET statut = ? WHERE id = ?");
    
    if ($stmt->execute([$statut, $rdv_id])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors du changement de statut']);
    }
}
?>