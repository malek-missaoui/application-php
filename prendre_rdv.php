<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("INSERT INTO rendez_vous (patient_id, medecin_id, date_rdv, notes) VALUES (?, ?, ?, ?)");
    
    if ($stmt->execute([$_SESSION['user_id'], $_POST['medecin_id'], $_POST['date_rdv'], $_POST['notes']])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la prise de rendez-vous']);
    }
}
?>