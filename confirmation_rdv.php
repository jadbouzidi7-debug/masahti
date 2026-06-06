<?php
require_once __DIR__ . '/db.php';
session_start();

// Check if user is logged in
if (empty($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$rdv_id = $_GET['rdv_id'] ?? null;

if (!$rdv_id) {
    header('Location: index1.html');
    exit;
}

try {
    // Fetch the appointment details
    $stmt = $pdo->prepare('SELECT r.rdv_id, r.date_rdv, r.heure_rdv, r.statut, r.date_creation,
        u.nom AS user_nom, u.prenom AS user_prenom, u.email AS user_email,
        m.nom AS med_nom, m.telephone AS med_telephone, s.nom_specialite
        FROM rendez_vous r
        LEFT JOIN users u ON r.user_id = u.user_id
        LEFT JOIN medecins m ON r.medecin_id = m.medecin_id
        LEFT JOIN specialites s ON m.specialite_id = s.id
        WHERE r.rdv_id = ? AND r.user_id = ?');
    $stmt->execute([$rdv_id, $_SESSION['user_id']]);
    $rdv = $stmt->fetch();

    if (!$rdv) {
        header('Location: index1.html');
        exit;
    }
} catch (PDOException $e) {
    http_response_code(500);
    die('Erreur serveur : ' . htmlspecialchars($e->getMessage()));
}

// Determine status color and icon
$statusClass = '';
$statusIcon = '';
$statusMessage = '';

if ($rdv['statut'] === 'confirmé') {
    $statusClass = 'confirmed';
    $statusIcon = '✓';
    $statusMessage = 'Votre rendez-vous a été confirmé par l\'administrateur.';
} elseif ($rdv['statut'] === 'annulé') {
    $statusClass = 'cancelled';
    $statusIcon = '✗';
    $statusMessage = 'Votre rendez-vous a été annulé.';
} else {
    $statusClass = 'pending';
    $statusIcon = '⏳';
    $statusMessage = 'Votre rendez-vous est en attente de confirmation par l\'administrateur.';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation - Rendez-vous Masahati</title>
    <style>
        :root {
            --red: #cc0000;
            --red-dark: #990000;
            --surface: #ffffff;
            --surface-alt: #fff1f1;
            --text: #1f1f1f;
            --muted: #666666;
            --shadow: 0 30px 80px rgba(0, 0, 0, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            background: radial-gradient(circle at top left, rgba(204, 0, 0, 0.12), transparent 30%), #fff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
            color: var(--text);
        }

        .container {
            background: var(--surface);
            border-radius: 32px;
            box-shadow: var(--shadow);
            max-width: 700px;
            width: 100%;
            padding: 36px;
            border: 1px solid rgba(204, 0, 0, 0.08);
        }

        .status-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .status-icon {
            font-size: 60px;
            margin: 0 auto 20px;
            width: 110px;
            height: 110px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: white;
            font-weight: bold;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .status-icon.confirmed {
            background-color: #4CAF50;
        }

        .status-icon.pending {
            background-color: #FFC107;
        }

        .status-icon.cancelled {
            background-color: #F44336;
        }

        h1 {
            color: var(--text);
            margin-bottom: 10px;
            font-size: 2.4rem;
        }

        .status-message {
            font-size: 1rem;
            color: var(--muted);
            margin-bottom: 30px;
        }

        .rdv-details {
            background: var(--surface-alt);
            border-left: 5px solid var(--red);
            padding: 24px;
            margin-bottom: 30px;
            border-radius: 24px;
        }

        .rdv-details h2 {
            font-size: 1.2rem;
            color: var(--text);
            margin-bottom: 18px;
            border-bottom: 2px solid var(--red);
            padding-bottom: 10px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 700;
            color: var(--muted);
            min-width: 140px;
        }

        .detail-value {
            color: var(--text);
            text-align: right;
            flex: 1;
        }

        .status-badge {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.95rem;
            margin-top: 10px;
        }

        .status-badge.confirmed {
            background-color: #e8f6ec;
            color: #1f7a3a;
        }

        .status-badge.pending {
            background-color: #fff5e6;
            color: #8a5d0e;
        }

        .status-badge.cancelled {
            background-color: #fde8e8;
            color: #8c1d1d;
        }

        .button-group {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 14px 20px;
            border-radius: 999px;
            font-size: 1rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            text-decoration: none;
            color: white;
            text-align: center;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .btn-primary {
            background: var(--red);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            background: var(--red-dark);
        }

        .btn-secondary {
            background: #f4f4f4;
            color: var(--text);
            border: 1px solid #ecebeb;
        }

        .btn-secondary:hover {
            background: #e8e8e8;
        }

        .info-box {
            background-color: #fff4f4;
            border-left: 5px solid var(--red);
            padding: 18px;
            margin: 20px 0;
            border-radius: 18px;
            color: #8a1f1f;
            font-size: 0.95rem;
        }

        @media (max-width: 680px) {
            .container {
                padding: 24px;
            }

            .detail-row {
                flex-direction: column;
                text-align: left;
            }

            .detail-value {
                text-align: left;
                margin-top: 8px;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="status-header">
            <div class="status-icon <?= $statusClass ?>">
                <?= $statusIcon ?>
            </div>
            <h1>Rendez-vous <?= ucfirst($rdv['statut']) ?></h1>
            <p class="status-message"><?= $statusMessage ?></p>
        </div>

        <div class="rdv-details">
            <h2>📋 Détails du rendez-vous</h2>
            
            <div class="detail-row">
                <span class="detail-label">Numéro RDV:</span>
                <span class="detail-value">#<?= htmlspecialchars($rdv['rdv_id']) ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Médecin:</span>
                <span class="detail-value"><?= htmlspecialchars($rdv['med_nom']) ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Spécialité:</span>
                <span class="detail-value"><?= htmlspecialchars($rdv['nom_specialite']) ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span class="detail-value"><?= htmlspecialchars($rdv['date_rdv']) ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Heure:</span>
                <span class="detail-value"><?= htmlspecialchars($rdv['heure_rdv']) ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Téléphone médecin:</span>
                <span class="detail-value"><?= htmlspecialchars($rdv['med_telephone'] ?? 'Non disponible') ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Statut:</span>
                <span class="detail-value">
                    <span class="status-badge <?= $statusClass ?>">
                        <?= ucfirst($rdv['statut']) ?>
                    </span>
                </span>
            </div>
        </div>

        <?php if ($rdv['statut'] === 'en attente'): ?>
        <div class="info-box">
            ℹ️ Votre rendez-vous a été enregistré avec succès. L'administrateur vous confirmera votre rendez-vous sous peu. Vous recevrez une notification par email.
        </div>
        <?php elseif ($rdv['statut'] === 'confirmé'): ?>
        <div class="info-box">
            ℹ️ Votre rendez-vous est confirmé ! N'oubliez pas de vous présenter quelques minutes avant l'heure convenue.
        </div>
        <?php elseif ($rdv['statut'] === 'annulé'): ?>
        <div class="info-box">
            ℹ️ Votre rendez-vous a été annulé. Veuillez contacter l'administrateur pour plus d'informations ou prendre un nouveau rendez-vous.
        </div>
        <?php endif; ?>

        <div class="button-group">
            <a href="rendez_vous_nouveau.php" class="btn btn-primary">Prendre un autre rendez-vous</a>
            <a href="index1.html" class="btn btn-secondary">Accueil</a>
        </div>
    </div>
</body>
</html>
