<?php
require_once 'config.php';

$search = $_GET['search'] ?? '';
$stmt = $pdo->prepare("SELECT u.nom, m.specialite FROM medecins m 
                       JOIN utilisateurs u ON m.utilisateur_id = u.id 
                       WHERE u.nom LIKE ? OR m.specialite LIKE ?");
$stmt->execute(["%$search%", "%$search%"]);
$medecins = $stmt->fetchAll();

foreach ($medecins as $medecin) {
    echo "<div style='padding: 10px; border-bottom: 1px solid #eee;'>
            <strong>Dr. {$medecin['nom']}</strong><br>
            <small>Spécialité: {$medecin['specialite']}</small>
          </div>";
}
?>