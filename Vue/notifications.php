<?php
session_start();
include '../Model/notifications.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: view_login.php");
    exit();
}

$notifications = Notification::getNotificationsUtilisateur($_SESSION['user_id']);
$nonLues = Notification::getNombreNonLues($_SESSION["user_id"]);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes notifications - MonRéseau</title>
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
            max-width: 1100px;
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
            content: "🔔";
            font-size: 28px;
        }

        /* Bouton tout marquer */
        .btn-mark-all {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            margin-bottom: 20px;
        }

        .btn-mark-all:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        /* Tableau */
        .notifications-table {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            width: 100%;
            border-collapse: collapse;
        }

        .notifications-table th {
            background: #667eea;
            color: white;
            padding: 15px;
            font-weight: 600;
            text-align: left;
        }

        .notifications-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        .notifications-table tr:hover {
            background: #f8f9ff;
        }

        /* Ligne non lue */
        .unread-row {
            background-color: #f0f2f5;
            font-weight: bold;
        }

        /* Badge statut */
        .status-read {
            color: #28a745;
            font-weight: 600;
        }

        .status-unread {
            color: #ff9800;
            font-weight: 600;
        }

        /* Bouton marquer lu */
        .btn-marquer {
            background: #667eea;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .btn-marquer:hover {
            background: #5a67d8;
            transform: scale(1.02);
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
            content: "🔔";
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
            
            .notifications-table th, .notifications-table td {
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
        <a href="notifications.php">🔔 Notifications <?php if($nonLues > 0) echo '('.$nonLues.')'; ?></a>
        <div class="nav-user">
            <span>👤 <?php echo htmlspecialchars($_SESSION['nom']); ?></span>
            <form action="../Controleurs/controlUtilisateurs.php" method="POST" style="display:inline">
                <button type="submit" name="logout" class="logout-btn">Déconnexion</button>
            </form>
        </div>
    </div>
</div>

<div class="container">
    <h1>Mes notifications</h1>

    <?php if($nonLues > 0): ?>
        <form method="POST" action="../Controleurs/controlNotification.php">
            <input type="hidden" name="action" value="marquer_tout_lu">
            <button type="submit" class="btn-mark-all">📖 Tout marquer comme lu (<?= $nonLues ?>)</button>
        </form>
    <?php endif; ?>

    <?php if(isset($notifications) && !empty($notifications)): ?>
        <table class="notifications-table" width="100%">
            <thead>
                <tr>
                     <th>Nom</th>
                    <th>Type</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($notifications as $n): ?>
   
                     
                    <tr class="<?php echo !$n['is_read'] ? 'unread-row' : ''; ?>">
                                         <td>
    <?php 
    //colone Nom


    if($n['type'] == 'demandeAmitié') {
        echo htmlspecialchars($n['demandeur_nom'] ?? 'Inconnu');
    } else {
        echo htmlspecialchars($n['recepteur_nom'] ?? 'Inconnu');
    }
    ?>
</td>
                       

                        <td>
                            <?php if($n['type'] == 'demandeAmitié'): ?>
                                📨 Demande
                            <?php elseif($n['type'] == 'demandeAcceptée'): ?>
                                ✅ Acceptée
                            <?php else: ?>
                                ❌ Refusée
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($n['type'] == 'demandeAmitié'): ?>
                             vous a envoyé une demande d'amitié
                            <?php elseif($n['type'] == 'demandeAcceptée'): ?>
                                Votre demande d'amitié a été <strong>acceptée</strong>
                            <?php else: ?>
                                Votre demande d'amitié a été <strong>refusée</strong>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($n['dateCreation'])); ?></td>
                        <td>
                            <?php if($n['is_read']): ?>
                                <span class="status-read">✓ Lu</span>
                            <?php else: ?>
                                <span class="status-unread">● Non lu</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if(!$n['is_read']): ?>
                                <form method="POST" action="../Controleurs/controlNotification.php" style="display:inline">
                                    <input type="hidden" name="action" value="marquer_lue">
                                    <input type="hidden" name="id" value="<?php echo $n['id']; ?>">
                                    <button type="submit" class="btn-marquer">
                                        ✓ Marquer lu
                                    </button>
                                </form>
                            <?php else: ?>
                                <span style="color:gray">✓</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            <p>Aucune notification</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>