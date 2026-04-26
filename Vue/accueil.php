<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: view_login.php");
    exit();
}

include '../Model/Utilisateurs.php';
include '../Model/Demande_amis.php';
include '../Model/Amis.php';
include '../Model/Notifications.php';

$nbAmis = Utilisateurs::getNombreAmis($_SESSION["user_id"]);
$demandes = DemandeAmi::getDemandesEnAttente($_SESSION["user_id"]);
$notifNonLues = Notification::getNombreNonLues($_SESSION["user_id"]);
$demandesEnvoyees = DemandeAmi::getDemandesEnvoyeesParMoi($_SESSION["user_id"]);
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - MonRéseau</title>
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

        /* Cartes statistiques */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            font-size: 36px;
            color: #667eea;
            margin-bottom: 10px;
        }

        .stat-card p {
            color: #666;
            font-size: 14px;
        }

        /* Cartes */
        .card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .card h2 {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
            display: inline-block;
        }

        /* Tableaux */
        .data-table {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            background: #667eea;
            color: white;
            padding: 12px 15px;
            font-weight: 600;
            text-align: left;
        }

        .data-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        .data-table tr:hover {
            background: #f8f9ff;
        }

        /* Boutons */
        .btn-success {
            background: #28a745;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .btn-success:hover {
            background: #218838;
            transform: scale(1.02);
        }

        .btn-danger {
            background: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .btn-danger:hover {
            background: #c82333;
            transform: scale(1.02);
        }

        .btn-warning {
            background: #ffc107;
            color: #333;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .btn-warning:hover {
            background: #e0a800;
            transform: scale(1.02);
        }

        /* Statuts */
        .statut-attente {
            color: #ff9800;
            font-weight: 600;
        }

        .statut-acceptee {
            color: #28a745;
            font-weight: 600;
        }

        .statut-refusee {
            color: #dc3545;
            font-weight: 600;
        }

        /* Message vide */
        .empty-state {
            background: white;
            border-radius: 16px;
            padding: 40px;
            text-align: center;
            color: #888;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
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
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .data-table th, .data-table td {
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
    <!-- Cartes statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3><?php echo $nbAmis; ?></h3>
            <p>👥 Amis</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $notifNonLues; ?></h3>
            <p>🔔 Notifications</p>
        </div>
        <div class="stat-card">
            <h3><?php echo count($demandes ?? []); ?></h3>
            <p>📨 Demandes reçues</p>
        </div>
    </div>

    <!-- Demandes reçues -->
    <div class="card">
        <h2>📨 Demandes reçues</h2>
        
        <?php if(!empty($demandes)): ?>
            <table class="data-table" width="100%">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($demandes as $d): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($d['nom']); ?></strong></td>
                            <td><?php echo htmlspecialchars($d['email']); ?></td>
                            <td>
                                <form method="POST" action="../Controleurs/controlAmie.php" style="display:inline">
                                    <input type="hidden" name="action" value="accepter">
                                    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                                    <button type="submit" class="btn-success">✓ Accepter</button>
                                </form>
                                <form method="POST" action="../Controleurs/controlAmie.php" style="display:inline">
                                    <input type="hidden" name="action" value="refuser">
                                    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                                    <button type="submit" class="btn-danger">✗ Refuser</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <p>📭 Aucune demande en attente</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Demandes que j'ai envoyées -->
    <div class="card">
        <h2>📤 Demandes que j'ai envoyées</h2>
        
        <?php if(!empty($demandesEnvoyees)): ?>
            <table class="data-table" width="100%">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Date d'envoi</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($demandesEnvoyees as $d): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($d['nom']); ?></strong></td>
                            <td><?php echo htmlspecialchars($d['email']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($d['date_demande'])); ?></td>
                            <td>
                                <?php if($d['statut'] == 'EN_ATTENTE'): ?>
                                    <span class="statut-attente">⏳ En attente</span>
                                <?php elseif($d['statut'] == 'ACCEPTEE'): ?>
                                    <span class="statut-acceptee">✓ Acceptée</span>
                                <?php elseif($d['statut'] == 'REFUSEE'): ?>
                                    <span class="statut-refusee">✗ Refusée</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($d['statut'] == 'EN_ATTENTE'): ?>
                                    <form method="POST" action="../Controleurs/controlAmie.php" style="display:inline">
                                        <input type="hidden" name="action" value="annuler_demande">
                                        <input type="hidden" name="id" value="<?php echo $d['id_demande']; ?>">
                                        <button type="submit" class="btn-warning" onclick="return confirm('Annuler cette demande ?')">
                                            ❌ Annuler
                                        </button>
                                    </form>
                                <?php elseif($d['statut'] == 'ACCEPTEE'): ?>
                                    <span style="color:#28a745;">✓ Amis</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <p>📭 Vous n'avez envoyé aucune demande</p>
                <p><a href="rechercheUser.php">🔍 Rechercher des amis</a></p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>