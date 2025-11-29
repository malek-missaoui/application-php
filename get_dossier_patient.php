<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'medecin') {
    exit('Accès non autorisé');
}

$patient_id = $_GET['patient_id'] ?? 0;

// Récupérer les informations du patient
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ? AND type_utilisateur = 'patient'");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch();

// Récupérer les rendez-vous du patient
$stmt = $pdo->prepare("SELECT r.*, u.nom as medecin_nom 
                       FROM rendez_vous r 
                       JOIN medecins m ON r.medecin_id = m.id 
                       JOIN utilisateurs u ON m.utilisateur_id = u.id 
                       WHERE r.patient_id = ? 
                       ORDER BY r.date_rdv DESC LIMIT 5");
$stmt->execute([$patient_id]);
$rendez_vous = $stmt->fetchAll();

// Récupérer les prescriptions
$stmt = $pdo->prepare("SELECT p.*, u.nom as medecin_nom 
                       FROM prescriptions p 
                       JOIN medecins m ON p.medecin_id = m.id 
                       JOIN utilisateurs u ON m.utilisateur_id = u.id 
                       WHERE p.patient_id = ? 
                       ORDER BY p.date_prescription DESC LIMIT 5");
$stmt->execute([$patient_id]);
$prescriptions = $stmt->fetchAll();

$dossier = "=== DOSSIER MÉDICAL ===\n\n";
$dossier .= "Patient: {$patient['nom']}\n";
$dossier .= "Email: {$patient['email']}\n\n";

$dossier .= "=== DERNIERS RENDEZ-VOUS ===\n";
foreach ($rendez_vous as $rdv) {
    $dossier .= "- " . date('d/m/Y H:i', strtotime($rdv['date_rdv'])) . " avec Dr. {$rdv['medecin_nom']} ({$rdv['statut']})\n";
}

$dossier .= "\n=== DERNIÈRES PRESCRIPTIONS ===\n";
foreach ($prescriptions as $prescription) {
    $dossier .= "- " . date('d/m/Y', strtotime($prescription['date_prescription'])) . " par Dr. {$prescription['medecin_nom']}\n";
    $dossier .= "  Médicaments: {$prescription['medicaments']}\n";
}

echo $dossier;
?>
