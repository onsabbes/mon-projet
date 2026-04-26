
<?php
session_start();

include '../Model/Utilisateurs.php';
include '../Model/amis.php';
include '../Model/demande_amis.php';
include '../Model/notifications.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: View_login.php");
    exit();
}

$resultats = [];
$recherche = "";

if (isset($_POST["submitRecherche"])) {
    $recherche = trim($_POST["recherche"]);
    $resultats = Utilisateurs::rechercherUtilisateurs($recherche, $_SESSION['user_id']);
}

$notifNonLues = Notification::getNombreNonLues($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche utilisateurs - MonRéseau</title>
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
            max-width: 1200px;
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
            content: "🔍";
            font-size: 28px;
        }

        h2 {
            font-size: 20px;
            color: #555;
            margin: 20px 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
            display: inline-block;
        }

        /* Formulaire de recherche */
        .search-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .search-form table {
            width: 100%;
        }

        .search-form td {
            padding: 8px;
        }

        .search-form label {
            font-weight: 500;
            color: #555;
        }

        .search-form input[type="text"] {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
            width: 100%;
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

        /* Tableau des résultats */
        .results-table {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            width: 100%;
            border-collapse: collapse;
        }

        .results-table th {
            background: #667eea;
            color: white;
            padding: 15px;
            font-weight: 600;
            text-align: left;
        }

        .results-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        .results-table tr:hover {
            background: #f8f9ff;
        }

        /* Badges de statut */
        .badge-ami {
            background: #d4edda;
            color: #155724;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-attente {
            background: #fff3cd;
            color: #856404;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-non-ami {
            background: #e2e3e5;
            color: #383d41;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        /* Bouton envoyer */
        .btn-envoyer {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-envoyer:hover {
            background: #218838;
            transform: scale(1.02);
        }

        .btn-envoyer:before {
            content: "➕ ";
        }

        /* Message aucun résultat */
        .empty-result {
            background: white;
            border-radius: 16px;
            padding: 40px;
            text-align: center;
            color: #888;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .empty-result:before {
            content: "🔍";
            font-size: 50px;
            display: block;
            margin-bottom: 15px;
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
            
            .results-table th, .results-table td {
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
    <h1>Rechercher des personnes</h1>

    <!-- Formulaire de recherche -->
    <div class="search-card">
        <form method="POST" class="search-form">
            <table>
                <tr>
                    <td><label>🔎 Nom ou email :</label></td>
                    <td>
                        <input type="text" name="recherche" value="<?= htmlspecialchars($recherche) ?>" placeholder="Entrez un nom ou email..." size="40">
                    </td>
                    <td>
                        <button type="submit" name="submitRecherche" class="search-btn">Chercher</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <!-- Résultats -->
    <?php if (isset($_POST["submitRecherche"])): ?>
        <h2>Résultats de recherche</h2>

        <?php if (!empty($resultats)): ?>
            <table class="results-table" width="100%">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultats as $u):
                        $estAmi = Ami::estAmi($_SESSION['user_id'], $u['id']);
                        $demandeEnvoyee = DemandeAmi::demandeExistante($_SESSION['user_id'], $u['id']);
                    ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($u['nom']) ?></strong></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                        <!---statut--->
                            <td>
                                <?php if ($estAmi): ?>
                                    <span class="badge-ami">✓ Déjà ami</span>
                                <?php elseif ($demandeEnvoyee): ?>
                                    <span class="badge-attente">⏳ Demande envoyée</span>
                                <?php else: ?>
                                    <span class="badge-non-ami">Non ami</span>
                                <?php endif; ?>
                            </td>
                            <!---action-->
                            <td>
                                <?php if ($estAmi): ?>
                                    <span style="color:green">✓</span>
                                <?php elseif ($demandeEnvoyee): ?>
                                    <span style="color:orange">En attente...</span>
                                <?php else: ?>
                                    <form method="POST" action="../Controleurs/controlAmie.php" style="display:inline">
                                        <input type="hidden" name="action" value="envoyer">
                                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                        <button type="submit" class="btn-envoyer">Ajouter</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-result">
                <p>Aucun résultat trouvé pour "<strong><?= htmlspecialchars($recherche) ?></strong>"</p>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

</body>
</html>