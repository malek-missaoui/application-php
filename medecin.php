<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// SIMULATION de connexion médecin
$_SESSION['user_id'] = 2;
$_SESSION['user_name'] = "Dr. Marie Dupont";
$_SESSION['user_type'] = "medecin";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Espace Médecin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        
        h1 {
            color: #2c3e50;
            text-align: center;
        }
        
        .section {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        h2 {
            color: #3498db;
            margin-top: 0;
        }
        
        button {
            background: #3498db;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
        }
        
        button:hover {
            background: #2980b9;
        }
        
        .rdv-list {
            list-style: none;
            padding: 0;
        }
        
        .rdv-item {
            background: #f8f9fa;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }
        
        .patient-info {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .rdv-time {
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <h1>Espace Médecin - <?php echo $_SESSION['user_name']; ?></h1>
    
    <div class="section">
        <h2>📅 Rendez-vous du Jour</h2>
        <ul class="rdv-list">
            <li class="rdv-item">
                <div class="patient-info">Ahmed Ben Salah</div>
                <div class="rdv-time">10:00 - Consultation générale</div>
                <button onclick="alert('Voir dossier patient')">Voir dossier</button>
                <button onclick="alert('Ajouter une note')">Ajouter note</button>
            </li>
            <li class="rdv-item">
                <div class="patient-info">Marie Dupont</div>
                <div class="rdv-time">11:30 - Suivi traitement</div>
                <button onclick="alert('Voir dossier patient')">Voir dossier</button>
                <button onclick="alert('Ajouter une note')">Ajouter note</button>
            </li>
        </ul>
    </div>
    
    <div class="section">
        <h2>👥 Dossiers Patients</h2>
        <button onclick="alert('Recherche patients')">Rechercher un patient</button>
        <button onclick="alert('Nouvelle consultation')">Nouvelle consultation</button>
    </div>
    
    <div class="section">
        <h2>💊 Prescriptions</h2>
        <button onclick="alert('Nouvelle prescription')">Nouvelle prescription</button>
        <button onclick="alert('Historique prescriptions')">Historique des prescriptions</button>
    </div>
    
    <div class="section">
        <h2>📊 Statistiques</h2>
        <p>Patients vus aujourd'hui: 2</p>
        <p>Rendez-vous restants: 3</p>
    </div>
    
    <br>
    <a href="index.html" style="color: #3498db; text-decoration: none;">← Retour à l'accueil</a>
    <button onclick="deconnexion()" style="background: #e74c3c; margin-left: 20px;">Déconnexion</button>

    <script>
        function deconnexion() {
            if (confirm('Voulez-vous vous déconnecter?')) {
                window.location.href = 'index.html';
            }
        }
    </script>
</body>
</html>