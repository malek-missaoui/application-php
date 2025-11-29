<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $type_utilisateur = $_POST['type_utilisateur'];
    $specialite = $_POST['specialite'] ?? '';
    
    try {
        $pdo->beginTransaction();
        
        // Insérer l'utilisateur
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, type_utilisateur) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $email, $password, $type_utilisateur]);
        
        // Si c'est un médecin, insérer dans la table medecins
        if ($type_utilisateur == 'medecin') {
            $user_id = $pdo->lastInsertId();
            $stmt = $pdo->prepare("INSERT INTO medecins (utilisateur_id, specialite) VALUES (?, ?)");
            $stmt->execute([$user_id, $specialite]);
        }
        
        $pdo->commit();
        echo json_encode(['success' => true]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
}
?>