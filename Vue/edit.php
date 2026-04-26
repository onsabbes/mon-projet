<?php
session_start();
include_once '../Model/Utilisateurs.php';
include_once '../Model/Notifications.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: view_login.php");
    exit();
}

$user = Utilisateurs::getUserById($_SESSION["user_id"]);
$notifNonLues = Notification::getNombreNonLues($_SESSION['user_id']);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon profil - MonRéseau</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            color: #1a1a2e;
        }

        /* Navigation */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo a {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #4a5568;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: #f0f2f5;
            color: #667eea;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 15px;
            padding-left: 20px;
            border-left: 1px solid #e2e8f0;
        }

        .nav-user span {
            font-weight: 500;
            color: #333;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #c82333;
        }

        /* Container */
        .container {
            max-width: 700px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Carte formulaire */
        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px;
            text-align: center;
            color: white;
        }

        .form-header h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .form-header p {
            opacity: 0.9;
            font-size: 14px;
        }

        .form-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="file"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }

        .current-image {
            margin-top: 10px;
            text-align: center;
        }

        .current-image img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #667eea;
        }

        .current-image p {
            margin-top: 5px;
            font-size: 12px;
            color: #666;
        }

        /* Boutons */
        .btn-submit {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
        }

        .btn-submit:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            margin-top: 15px;
        }

        .btn-delete:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .btn-back {
            display: inline-block;
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            text-align: center;
        }

        .btn-back:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        hr {
            margin: 25px 0;
            border: none;
            border-top: 1px solid #e0e0e0;
        }

        h3 {
            color: #dc3545;
            margin-bottom: 15px;
            font-size: 18px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                text-align: center;
            }
            
            .nav-links {
                justify-content: center;
            }
            
            .nav-user {
                border-left: none;
                padding-left: 0;
            }
            
            .form-body {
                padding: 20px;
            }
        }
    </style>
</head>
<body>



<!-- Navigation -->
<div class="navbar">
    <div class="logo">
        <a href="accueil.php">MonRéseau</a>
    </div>
    <div class="nav-links">
        <a href="accueil.php">🏠 Accueil</a>
        <a href="listeamis.php">👥 Amis</a>
        <a href="rechercheUser.php">🔍 Rechercher</a>
        <a href="notifications.php">🔔 Notifications <?php if($notifNonLues > 0) echo '('.$notifNonLues.')'; ?></a>
        <div class="nav-user">
            <span>👤 <?php echo htmlspecialchars($_SESSION['nom']); ?></span>
            <form action="../Controleurs/controlUtilisateurs.php" method="POST" style="display:inline">
                <button type="submit" name="logout" class="logout-btn">Déconnexion</button>
            </form>
        </div>
    </div>
</div>

<div class="container">
    <div class="form-card">
        <div class="form-header">
            <h2>✏️ Modifier mon profil</h2>
            <p>Mettez à jour vos informations personnelles</p>
        </div>
        
        <div class="form-body">
            <form action="../Controleurs/controlUtilisateurs.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>👤 Nom complet</label>
                    <input type="text" name="nom" value="<?php echo htmlspecialchars($user['nom']); ?>" required>
                </div>

                <div class="form-group">
                    <label>📧 Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label>🔒 Nouveau mot de passe</label>
                    <input type="password" name="motDePasse" placeholder="Laisser vide si inchangé">
                </div>

                <div class="form-group">
                    <label>🖼️ Photo de profil</label>
                    <input type="file" name="image" accept="image/*">
                    
                    <?php if (!empty($user['image'])): ?>
                        <div class="current-image">
                            <img src="../uploads/<?php echo htmlspecialchars($user['image']); ?>" alt="Photo actuelle">
                            <p>Photo actuelle</p>
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" name="update" class="btn-submit">💾 Enregistrer les modifications</button>
            </form>

            <hr>

      

           
            
            <a href="profil.php" class="btn-back">← Retour au profil</a>
        </div>
    </div>
</div>

</body>
</html>