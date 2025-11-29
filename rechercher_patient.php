<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'medecin') {
    exit('Accès non autorisé');
}

$search = $_GET['search'] ?? '';
$stmt = $pdo->prepare("SELECT id, nom, email FROM utilisateurs 
                       WHERE type_utilisateur = 'patient' AND nom LIKE ?");
$stmt->execute(["%$search%"]);
$patients = $stmt->fetchAll();

foreach ($patients as $patient) {
    echo "<div style='padding: 10px; border-bottom: 1px solid #eee;'>
            <strong>{$patient['nom']}</strong><br>
            <small>Email: {$patient['email']}</small><br>
            <button onclick='voirDossier({$patient['id']})' style='background: #3498db; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; margin-top: 5px;'>Voir dossier</button>
          </div>";
}
?>
