<?php
session_start();
include_once '../Model/Utilisateurs.php';
include_once '../Model/Notifications.php';
include_once '../Model/amis.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: view_login.php");
    exit();
}

$notifNonLues = Notification::getNombreNonLues($_SESSION['user_id']);
$nbAmis = Utilisateurs::getNombreAmis($_SESSION['user_id']);
$user = Utilisateurs::getUserById($_SESSION["user_id"]);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - MonRéseau</title>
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
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Carte profil */
        .profile-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }

        .profile-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .profile-header p {
            opacity: 0.9;
        }

        .profile-body {
            padding: 30px;
        }

        .profile-image {
            text-align: center;
            margin-bottom: 25px;
        }

        .profile-image img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .profile-info {
            margin-bottom: 25px;
        }

        .info-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .info-label {
            width: 120px;
            font-weight: 600;
            color: #555;
        }

        .info-value {
            flex: 1;
            color: #333;
        }

        /* Boutons */
        .btn-edit {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
            text-decoration: none;
            margin-right: 10px;
        }

        .btn-edit:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
            text-decoration: none;
        }

        .btn-delete:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .btn-logout {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            margin-top: 20px;
        }

        .btn-logout:hover {
            background: #5a6268;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        /* Stats */
        .stats-mini {
            display: flex;
            gap: 20px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .stat-mini {
            text-align: center;
            flex: 1;
        }

        .stat-mini .number {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }

        .stat-mini .label {
            font-size: 12px;
            color: #666;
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
            
            .profile-body {
                padding: 20px;
            }
            
            .info-row {
                flex-direction: column;
            }
            
            .info-label {
                width: 100%;
                margin-bottom: 5px;
            }
            
            .button-group {
                flex-direction: column;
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
    <div class="profile-card">
        <div class="profile-header">
            <h1>Mon profil</h1>
            <p>Gérez vos informations personnelles</p>
        </div>
        
        <div class="profile-body">
            <div class="profile-image">
                <?php if (!empty($user['image'])): ?>
                    <img src="../uploads/<?php echo htmlspecialchars($user['image']); ?>" alt="Photo de profil">
                <?php else: ?>
                    <img src="../assets/images/default-avatar.png" alt="Avatar par défaut">
                <?php endif; ?>
            </div>
            
            <div class="profile-info">
                <div class="info-row">
                    <div class="info-label">👤 Nom complet</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['nom']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">📧 Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">📅 Membre depuis</div>
                    <div class="info-value"><?php echo date('d/m/Y', strtotime($user['dateCreation'] ?? 'now')); ?></div>
                </div>
            </div>
            
            <div class="stats-mini">
                <div class="stat-mini">
                    <div class="number"><?php echo $nbAmis; ?></div>
                    <div class="label">Amis</div>
                </div>
                <div class="stat-mini">
                    <div class="number"><?php echo $notifNonLues; ?></div>
                    <div class="label">Notifications</div>
                </div>
            </div>
            
            <div class="button-group">
              
                <a href="edit.php" class="btn-edit">✏️ Modifier mon profil</a>
                <a href="#" class="btn-delete" onclick="return confirm('Supprimer votre compte ? Cette action est irréversible !')">🗑️ Supprimer mon compte</a>
            </div>
            
            <form action="../Controleurs/controlUtilisateurs.php" method="POST">
                <button type="submit" name="logout" class="btn-logout">🚪 Déconnexion</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>*


