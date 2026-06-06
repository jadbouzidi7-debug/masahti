<?php
require_once __DIR__ . '/db.php';
session_start();

if (empty($_SESSION['medecin_id'])) {
    header('Location: medecin_login.html');
    exit;
}

$medecin_id = intval($_SESSION['medecin_id']);
$selected_medecin = null;
$rdvs = [];
$error = null;

try {
    $medStmt = $pdo->prepare('SELECT medecin_id, nom FROM medecins WHERE medecin_id = ? LIMIT 1');
    $medStmt->execute([$medecin_id]);
    $selected_medecin = $medStmt->fetch();

    if (!$selected_medecin) {
        $error = 'Médecin introuvable.';
    } else {
        $stmt = $pdo->prepare('SELECT r.rdv_id, r.date_rdv, r.heure_rdv, r.statut, r.date_creation,
            u.nom AS user_nom, u.prenom AS user_prenom, u.email AS user_email, u.telephone AS user_tel,
            s.nom_specialite
            FROM rendez_vous r
            LEFT JOIN users u ON r.user_id = u.user_id
            LEFT JOIN medecins m ON r.medecin_id = m.medecin_id
            LEFT JOIN specialites s ON m.specialite_id = s.id
            WHERE r.medecin_id = ?
            ORDER BY r.date_rdv DESC, r.heure_rdv DESC');
        $stmt->execute([$medecin_id]);
        $rdvs = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $error = 'Erreur lors du chargement des rendez-vous.';
}

$stats = [
    'total' => count($rdvs),
    'attente' => count(array_filter($rdvs, fn($r) => $r['statut'] === 'en attente')),
    'confirmes' => count(array_filter($rdvs, fn($r) => $r['statut'] === 'confirmé')),
    'annules' => count(array_filter($rdvs, fn($r) => $r['statut'] === 'annulé'))
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Médecin - Masahati</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #cc0000;
            font-size: 24px;
        }

        .header-info {
            text-align: right;
        }

        .header-info p {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .logout-btn {
            background: #cc0000;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #990000;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-card h3 {
            color: #666;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-card.total .stat-number { color: #333; }
        .stat-card.attente .stat-number { color: #FFC107; }
        .stat-card.confirmes .stat-number { color: #4CAF50; }
        .stat-card.annules .stat-number { color: #F44336; }

        .table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table-header {
            background: #cc0000;
            color: white;
            padding: 15px 20px;
        }

        .table-header h2 {
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f9f9f9;
            border-bottom: 2px solid #cc0000;
        }

        th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
            color: #333;
            font-size: 13px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f9f9f9;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            text-align: center;
        }

        .status-attente {
            background: #fff3cd;
            color: #856404;
        }

        .status-confirme {
            background: #d4edda;
            color: #155724;
        }

        .status-annule {
            background: #f8d7da;
            color: #721c24;
        }

        .action-form {
            display: inline-flex;
            gap: 5px;
        }

        .action-form select {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 12px;
        }

        .action-form button {
            padding: 5px 12px;
            background: #cc0000;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .action-form button:hover {
            background: #990000;
        }

        .empty-message {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-message p {
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 10px;
            }

            .header-info {
                text-align: left;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 8px;
            }

            .stats-container {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <div>
                <h1>Masahati - Dashboard Médecin</h1>
            </div>
            <div class="header-info">
                <?php if ($selected_medecin): ?>
                    <p><strong><?= htmlspecialchars($selected_medecin['nom']) ?></strong></p>
                    <a href="medecin_logout.php" class="logout-btn">Changer de médecin</a>
                <?php else: ?>
                    <p><strong>Accès public</strong></p>
                    <a href="medecin_login.html" class="logout-btn">Connexion médecin</a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!$selected_medecin): ?>
            <div class="table-container">
                <div class="table-header">
                    <h2>Choisissez un médecin</h2>
                </div>
                <?php if ($error): ?>
                    <div class="empty-message"><p><?= htmlspecialchars($error) ?></p></div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Nom du médecin</th>
                                <th>Accès</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($medecins as $med): ?>
                                <tr>
                                    <td><?= htmlspecialchars($med['nom']) ?></td>
                                    <td><a href="medecin_dashboard.php?medecin_id=<?= $med['medecin_id'] ?>">Voir le dashboard</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="stats-container">
            <div class="stat-card total">
                <h3>Total RDV</h3>
                <div class="stat-number"><?= $stats['total'] ?></div>
            </div>
            <div class="stat-card attente">
                <h3>En Attente</h3>
                <div class="stat-number"><?= $stats['attente'] ?></div>
            </div>
            <div class="stat-card confirmes">
                <h3>Confirmés</h3>
                <div class="stat-number"><?= $stats['confirmes'] ?></div>
            </div>
            <div class="stat-card annules">
                <h3>Annulés</h3>
                <div class="stat-number"><?= $stats['annules'] ?></div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>Rendez-vous</h2>
            </div>

            <?php if (empty($rdvs)): ?>
                <div class="empty-message">
                    <p>Aucun rendez-vous à afficher.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rdvs as $rdv): ?>
                            <tr>
                                <td><?= htmlspecialchars($rdv['user_prenom'] . ' ' . $rdv['user_nom']) ?></td>
                                <td><?= htmlspecialchars($rdv['user_email']) ?></td>
                                <td><?= htmlspecialchars($rdv['user_tel']) ?></td>
                                <td><?= htmlspecialchars($rdv['date_rdv']) ?></td>
                                <td><?= htmlspecialchars($rdv['heure_rdv']) ?></td>
                                <td>
                                    <span class="status-badge status-<?= strtolower($rdv['statut']) ?>">
                                        <?= htmlspecialchars($rdv['statut']) ?>
                                    </span>
                                </td>
                                <td>
                                    <form action="medecin_update_rdv.php" method="POST" class="action-form">
                                        <input type="hidden" name="rdv_id" value="<?= $rdv['rdv_id'] ?>">
                                        <input type="hidden" name="medecin_id" value="<?= $medecin_id ?>">
                                        <select name="statut">
                                            <option value="en attente" <?= $rdv['statut'] === 'en attente' ? 'selected' : '' ?>>En attente</option>
                                            <option value="confirmé" <?= $rdv['statut'] === 'confirmé' ? 'selected' : '' ?>>Confirmé</option>
                                            <option value="annulé" <?= $rdv['statut'] === 'annulé' ? 'selected' : '' ?>>Annulé</option>
                                        </select>
                                        <button type="submit">Mettre à jour</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    </div>
</body>
</html>
