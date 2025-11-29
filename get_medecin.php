<?php
require_once 'config.php';

header('Content-Type: application/json');
$stmt = $pdo->query("SELECT m.id, u.nom, m.specialite FROM medecins m 
                     JOIN utilisateurs u ON m.utilisateur_id = u.id");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>