<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// SIMULATION de connexion admin
$_SESSION['user_id'] = 3;
$_SESSION['user_name'] = "Administrateur";
$_SESSION['user_type'] = "admin";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Espace Administrateur</title>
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 15px;
        }
        
        .stat-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            border-left: 4px solid #3498db;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <h1>Espace Administrateur</h1>
    
    <div class="section">
        <h2>📊 Statistiques Globales</h2>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">156</div>
                <div>Patients Actifs</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">24</div>
                <div>Médecins</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">42</div>
                <div>RDV Aujourd'hui</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">89%</div>
                <div>Taux d'Occupation</div>
            </div>
        </div>
    </div>
    
    <div class="section">
        <h2>👥 Gestion Utilisateurs</h2>
        <button onclick="alert('Ajouter utilisateur')">Ajouter Utilisateur</button>
        <button onclick="alert('Liste utilisateurs')">Voir Tous les Utilisateurs</button>
    </div>
    
    <div class="section">
        <h2>📅 Gestion Rendez-vous</h2>
        <button onclick="alert('Voir tous les RDV')">Voir Tous les Rendez-vous</button>
        <button onclick="alert('Statistiques RDV')">Statistiques Avancées</button>
    </div>
    
    <div class="section">
        <h2>⚡ Actions Rapides</h2>
        <button onclick="alert('Générer rapport')">Générer Rapport</button>
        <button onclick="alert('Paramètres système')">Paramètres Système</button>
        <button onclick="alert('Sauvegarde')">Sauvegarde Données</button>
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