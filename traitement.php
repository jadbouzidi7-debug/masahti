<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: page2_localisation.html');
    exit;
}

$location = trim($_POST['location'] ?? '');
$speciality = trim($_POST['speciality'] ?? '');

if ($location === '' || $speciality === '') {
    header('Location: page2_localisation.html');
    exit;
}

try {
    $stmt = $pdo->prepare(
        'SELECT m.medecin_id, m.nom, m.adresse, m.telephone, m.email, s.nom_specialite, l.nom_ville
         FROM medecins m
         LEFT JOIN specialites s ON m.specialite_id = s.id
         LEFT JOIN localisations l ON m.ville_id = l.id
         WHERE LOWER(l.nom_ville) = LOWER(?)
           AND LOWER(s.nom_specialite) = LOWER(?)
         ORDER BY m.nom'
    );
    $stmt->execute([$location, $speciality]);
    $medecins = $stmt->fetchAll();
} catch (PDOException $e) {
    $medecins = [];
    $error = 'Erreur lors de la recherche des médecins. Veuillez réessayer.';
}

function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats - Recherche médecin</title>
    <style>
        :root {
            --red: #cc0000;
            --red-dark: #990000;
            --surface: #ffffff;
            --surface-alt: #fff5f5;
            --text: #1f1f1f;
            --muted: #666666;
            --shadow: 0 30px 80px rgba(0, 0, 0, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', Arial, sans-serif;
            background: radial-gradient(circle at top left, rgba(204, 0, 0, 0.12), transparent 30%), #fff;
            color: var(--text);
            padding: 24px;
        }

        .page-shell {
            max-width: 1080px;
            margin: 0 auto;
            padding: 24px;
        }

        .hero {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
            align-items: center;
        }

        .hero h1 {
            font-size: clamp(2rem, 3vw, 2.6rem);
            margin-bottom: 8px;
        }

        .hero p {
            max-width: 720px;
            color: var(--muted);
            line-height: 1.7;
        }

        .card-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .doctor-card {
            background: var(--surface);
            border-radius: 24px;
            box-shadow: var(--shadow);
            padding: 24px;
            border: 1px solid rgba(204, 0, 0, 0.12);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .doctor-card h2 {
            margin: 0;
            color: var(--red);
            font-size: 1.2rem;
        }

        .doctor-info {
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .doctor-meta {
            display: grid;
            gap: 8px;
        }

        .doctor-meta span {
            display: block;
            color: var(--text);
        }

        .actions {
            margin-top: auto;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 999px;
            border: none;
            cursor: pointer;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .btn-primary {
            background: var(--red);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            background: var(--red-dark);
        }

        .btn-secondary {
            background: #f4f4f4;
            color: var(--text);
        }

        .empty-state,
        .alert {
            background: #fff5f5;
            border-left: 6px solid var(--red);
            padding: 18px 20px;
            border-radius: 18px;
            color: var(--text);
            margin-bottom: 24px;
        }

        .alert strong {
            display: block;
            margin-bottom: 6px;
        }

        @media (max-width: 820px) {
            .hero {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
<div class="page-shell">
    <div class="hero">
        <div>
            <h1>Résultats de recherche</h1>
            <p>Médecins trouvés pour la ville « <?= escape($location) ?> » et la spécialité « <?= escape($speciality) ?> ».</p>
        </div>
        <div class="actions">
            <a href="page2_localisation.html" class="btn btn-secondary">Modifier la recherche</a>
            <a href="index1.html" class="btn btn-secondary">Retour accueil</a>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert">
            <strong>Erreur :</strong>
            <?= escape($error) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($medecins)): ?>
        <div class="empty-state">
            <strong>Aucun médecin trouvé.</strong>
            Essayez une autre ville ou spécialité pour trouver un médecin disponible.
        </div>
    <?php else: ?>
        <div class="card-list">
            <?php foreach ($medecins as $med): ?>
                <article class="doctor-card">
                    <h2><?= escape($med['nom']) ?></h2>
                    <div class="doctor-info">
                        <p><strong>Spécialité :</strong> <?= escape($med['nom_specialite']) ?></p>
                        <p><strong>Ville :</strong> <?= escape($med['nom_ville']) ?></p>
                        <p><strong>Adresse :</strong> <?= escape($med['adresse'] ?: 'Non renseignée') ?></p>
                        <p><strong>Téléphone :</strong> <?= escape($med['telephone'] ?: 'Non renseigné') ?></p>
                        <p><strong>Email :</strong> <?= escape($med['email'] ?: 'Non renseigné') ?></p>
                    </div>
                    <div class="actions">
                        <a href="rendez_vous_nouveau.php?medecin_id=<?= urlencode($med['medecin_id']) ?>" class="btn btn-primary">Prendre rendez-vous</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
