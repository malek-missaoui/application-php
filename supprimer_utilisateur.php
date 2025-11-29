<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
    exit();
}

$user_id = $_GET['id'] ?? 0;

try {
    $pdo->beginTransaction();
    
    // Vérifier si c'est un médecin
    $stmt = $pdo->prepare("SELECT type_utilisateur FROM utilisateurs WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if ($user['type_utilisateur'] == 'medecin') {
        // Supprimer d'abord de la table medecins
        $stmt = $pdo->prepare("DELETE FROM medecins WHERE utilisateur_id = ?");
        $stmt->execute([$user_id]);
    }
    
    // Supprimer l'utilisateur
    $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
    $stmt->execute([$user_id]);
    
    $pdo->commit();
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
}
?>