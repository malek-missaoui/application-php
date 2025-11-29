<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// SIMULATION de connexion utilisateur
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = "Ahmed Ben Salah"; 
$_SESSION['user_type'] = "patient";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Espace Patient</title>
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
            font-size: 16px;
            margin: 5px;
        }
        
        button:hover {
            background: #2980b9;
        }
        
        .rdv-item {
            background: #f8f9fa;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }
    </style>
</head>
<body>
    <h1>Espace Patient - <?php echo $_SESSION['user_name']; ?></h1>
    
    <div class="section">
        <h2>Mes Rendez-vous</h2>
        <div class="rdv-item">
            <strong>Dr. Marie Dupont</strong><br>
            <small>Spécialité: Cardiologie</small><br>
            <small>Date: 01/12/2024 10:00</small><br>
            <small>Statut: confirmé</small>
        </div>
        <p>Aucun autre rendez-vous pour le moment</p>
    </div>
    
    <div class="section">
        <h2>Prendre un Rendez-vous</h2>
        <button onclick="alert('Fonctionnalité à venir')">Nouveau Rendez-vous</button>
    </div>
    
    <div class="section">
        <h2>Mon Profil</h2>
        <p><strong>Nom:</strong> <?php echo $_SESSION['user_name']; ?></p>
        <p><strong>Email:</strong> ahmed@patient.com</p>
        <button onclick="alert('Modification à venir')">Modifier le Profil</button>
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