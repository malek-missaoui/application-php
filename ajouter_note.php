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
    $notes = $_POST['notes'];
    
    $stmt = $pdo->prepare("UPDATE rendez_vous SET notes = CONCAT(COALESCE(notes, ''), '\n', ?) WHERE id = ?");
    
    if ($stmt->execute([$notes, $rdv_id])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout de la note']);
    }
}
?>
