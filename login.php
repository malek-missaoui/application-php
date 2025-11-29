<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Simulation de connexion
    if ($email === 'ahmed@patient.com' && $password === 'password123') {
        session_start();
        $_SESSION['user_id'] = 1;
        $_SESSION['user_name'] = "Ahmed Ben Salah";
        $_SESSION['user_type'] = "patient";
        header('Location: patient.php');
        exit();
    }
    elseif ($email === 'marie@medecin.com' && $password === 'password123') {
        session_start();
        $_SESSION['user_id'] = 2;
        $_SESSION['user_name'] = "Dr. Marie Dupont";
        $_SESSION['user_type'] = "medecin";
        header('Location: medecin.php');
        exit();
    }
    elseif ($email === 'admin@hopital.tn' && $password === 'admin123') {
        session_start();
        $_SESSION['user_id'] = 3;
        $_SESSION['user_name'] = "Administrateur";
        $_SESSION['user_type'] = "admin";
        header('Location: admin.php');
        exit();
    }
    else {
        $error = "Email ou mot de passe incorrect!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Connexion</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
        }
        
        h2 {
            color: #333;
            margin-bottom: 30px;
            font-size: 24px;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        
        .champ-formulaire {
            padding: 12px 15px;
            width: 100%;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        .champ-formulaire:focus {
            border-color: #3498db;
            outline: none;
        }
        
        .error {
            color: red;
            margin-bottom: 15px;
        }
        
        button {
            padding: 12px;
            width: 100%;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        button:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Connexion</h2>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="champ-formulaire" placeholder="email" required>
            </div>
            
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" class="champ-formulaire" placeholder="Mot de passe" required>
            </div>
            
            <button type="submit">Se Connecter</button>
        </form>
        
        <div style="margin-top: 20px; font-size: 14px; color: #666;">
            <p><strong>Comptes de test :</strong></p>
            <p>Patient: ahmed@patient.com / password123</p>
            <p>Médecin: marie@medecin.com / password123</p>
            <p>Admin: admin@hopital.tn / admin123</p>
        </div>
    </div>
</body>
</html>