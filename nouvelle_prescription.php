<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'medecin') {
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer l'ID du médecin
    $stmt = $pdo->prepare("SELECT id FROM medecins WHERE utilisateur_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $medecin = $stmt->fetch();
    $medecin_id = $medecin['id'];
    
    $stmt = $pdo->prepare("INSERT INTO prescriptions (patient_id, medecin_id, medicaments, instructions) VALUES (?, ?, ?, ?)");
    
    if ($stmt->execute([$_POST['patient_id'], $medecin_id, $_POST['medicaments'], $_POST['instructions']])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la création de la prescription']);
    }
}
?>
