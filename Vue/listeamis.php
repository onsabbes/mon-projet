<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: view_login.php");
    exit();
}

include '../Model/amis.php';
include '../Model/notifications.php';

$recherche = isset($_POST['recherche']) ? trim($_POST['recherche']) : '';
$recherche_effectuee = false;

if (!empty($recherche)) {
    $amis = Ami::rechercherAmi($_SESSION['user_id'], $recherche);
    $recherche_effectuee = true;
} else {
    $amis = Ami::getListeAmis($_SESSION['user_id']);
}

$notifNonLues = Notification::getNombreNonLues($_SESSION['user_id']);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes amis - MonRéseau</title>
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
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Titre */
        h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        h1:before {
            content: "👥";
            font-size: 28px;
        }

        /* Carte recherche */
        .search-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .search-form {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-form input[type="text"] {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-form input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }

        .search-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .search-btn:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }

        .reset-btn {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .reset-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        /* Info recherche */
        .info-card {
            background: #e3f2fd;
            border-radius: 12px;
            padding: 12px 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .info-card span {
            color: #0066cc;
            font-weight: 500;
        }

        .info-card a {
            color: #667eea;
            text-decoration: none;
        }

        .info-card a:hover {
            text-decoration: underline;
        }

        /* Tableau */
        .friends-table {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            width: 100%;
            border-collapse: collapse;
        }

        .friends-table th {
            background: #667eea;
            color: white;
            padding: 15px;
            font-weight: 600;
            text-align: left;
        }

        .friends-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        .friends-table tr:hover {
            background: #f8f9ff;
        }

        /* Bouton supprimer */
        .btn-supprimer {
            background: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .btn-supprimer:hover {
            background: #c82333;
            transform: scale(1.02);
        }

        .btn-supprimer:before {
            content: "🗑️ ";
        }

        /* Message vide */
        .empty-state {
            background: white;
            border-radius: 16px;
            padding: 50px;
            text-align: center;
            color: #888;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .empty-state:before {
            content: "👥";
            font-size: 50px;
            display: block;
            margin-bottom: 15px;
        }

        .empty-state a {
            color: #667eea;
            text-decoration: none;
        }

        .empty-state a:hover {
            text-decoration: underline;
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
            
            .search-form {
                flex-direction: column;
            }
            
            .search-form input[type="text"] {
                width: 100%;
            }
            
            .friends-table th, .friends-table td {
                padding: 8px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>



<!-- Navigation -->
<div class="navbar">
    <div class="logo">
        <a href="profil.php">MonRéseau</a>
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
    <h1>Mes amis</h1>

    <!-- Formulaire de recherche -->
    <div class="search-card">
        <form method="POST" class="search-form">
            <input type="text" name="recherche" placeholder="Nom exact de l'ami..." value="<?php echo htmlspecialchars($recherche); ?>">
            <button type="submit" name="submitRecherche" class="search-btn">🔍 Chercher</button>
            <?php if($recherche_effectuee): ?>
                <a href="listeamis.php" class="reset-btn">⟳ Voir tous</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Info recherche -->
    <?php if($recherche_effectuee): ?>
        <div class="info-card">
            <span>🔍 Résultat pour "<strong><?php echo htmlspecialchars($recherche); ?></strong>"</span>
            <span><?php echo count($amis); ?> ami(s) trouvé(s)</span>
        </div>
    <?php endif; ?>

    <!-- Tableau des amis -->
    <?php if(!empty($amis)): ?>
        <table class="friends-table" width="100%">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($amis as $a): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($a['nom']); ?></strong></td>
                        <td><?php echo htmlspecialchars($a['email']); ?></td>
                        <td>
                            <form method="POST" action="../Controleurs/controlAmie.php" style="display:inline">
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                                <button type="submit" class="btn-supprimer" onclick="return confirm('Supprimer <?php echo htmlspecialchars($a['nom']); ?> ?')">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            <?php if($recherche_effectuee): ?>
                <p>Aucun ami trouvé avec le nom "<strong><?php echo htmlspecialchars($recherche); ?></strong>"</p>
                <p><a href="listeamis.php">Voir tous mes amis</a></p>
            <?php else: ?>
                <p>Vous n'avez pas encore d'amis.</p>
                <p><a href="rechercheUser.php">🔍 Ajouter des amis</a></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>