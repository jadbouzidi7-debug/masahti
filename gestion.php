<?php
require_once __DIR__ . '/db.php';
session_start();

// Fetch medecins with speciality, city and account email
$medStmt = $pdo->query('SELECT m.medecin_id, m.nom, m.adresse, m.telephone, m.email, s.nom_specialite, l.nom_ville
    FROM medecins m
    LEFT JOIN specialites s ON m.specialite_id = s.id
    LEFT JOIN localisations l ON m.ville_id = l.id
    ORDER BY m.nom');
$medecins = $medStmt->fetchAll();

// Fetch rendez-vous with user and medecin
$rdvStmt = $pdo->query('SELECT r.rdv_id, r.date_rdv, r.heure_rdv, r.statut, r.date_creation,
    u.nom AS user_nom, u.prenom AS user_prenom, m.nom AS med_nom
    FROM rendez_vous r
    LEFT JOIN users u ON r.user_id = u.user_id
    LEFT JOIN medecins m ON r.medecin_id = m.medecin_id
    ORDER BY r.date_rdv DESC, r.heure_rdv DESC');
$rdvs = $rdvStmt->fetchAll();

// Fetch specialites and localisations for add form
$specs = $pdo->query('SELECT id, nom_specialite FROM specialites')->fetchAll();
$villes = $pdo->query('SELECT id, nom_ville FROM localisations')->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Gestion - Medecins & RDV</title>
    <style>
        body{font-family:Arial; padding:20px}
        table{border-collapse:collapse; width:100%; margin-bottom:20px}
        th,td{border:1px solid #ddd; padding:8px}
        th{background:#cc0000;color:#fff}
        form.inline{display:inline}
    </style>
</head>
<body>

<h1>Gestion des médecins</h1>

<h2>Ajouter un médecin</h2>
<form action="add_medecin.php" method="POST">
    <label>Nom: <input name="nom" required></label>
    <label>Spécialité:
        <select name="specialite_id">
            <?php foreach($specs as $s): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nom_specialite']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Ville:
        <select name="ville_id">
            <?php foreach($villes as $v): ?>
                <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['nom_ville']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Adresse: <input name="adresse"></label>
    <label>Téléphone: <input name="telephone"></label>
    <label>Email compte médecin: <input type="email" name="email" required></label>
    <label>Mot de passe: <input type="password" name="password" required></label>
    <button type="submit">Ajouter</button>
</form>

<h2>Liste des médecins</h2>
<table>
    <thead>
        <tr><th>Nom</th><th>Spécialité</th><th>Ville</th><th>Adresse</th><th>Tél</th><th>Email</th><th>Compte</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach($medecins as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['nom']) ?></td>
            <td><?= htmlspecialchars($m['nom_specialite']) ?></td>
            <td><?= htmlspecialchars($m['nom_ville']) ?></td>
            <td><?= htmlspecialchars($m['adresse']) ?></td>
            <td><?= htmlspecialchars($m['telephone']) ?></td>
            <td><?= htmlspecialchars($m['email'] ?? '') ?></td>
            <td><?= !empty($m['email']) ? 'Compte actif' : 'Pas de compte' ?></td>
            <td>
                <form class="inline" action="delete_medecin.php" method="POST" onsubmit="return confirm('Supprimer ce médecin ?');">
                    <input type="hidden" name="medecin_id" value="<?= $m['medecin_id'] ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h1>Gestion des rendez-vous</h1>
<table>
    <thead>
        <tr><th>Patient</th><th>Médécin</th><th>Date</th><th>Heure</th><th>Statut</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php if (empty($rdvs)): ?>
        <tr>
            <td colspan="6" style="text-align:center; padding:20px; color:#555;">Aucun rendez-vous trouvé.</td>
        </tr>
    <?php else: ?>
        <?php foreach($rdvs as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['user_prenom'] . ' ' . $r['user_nom']) ?></td>
                <td><?= htmlspecialchars($r['med_nom']) ?></td>
                <td><?= htmlspecialchars($r['date_rdv']) ?></td>
                <td><?= htmlspecialchars($r['heure_rdv']) ?></td>
                <td><?= htmlspecialchars($r['statut']) ?></td>
                <td>
                    <form action="update_rdv_status.php" method="POST">
                        <input type="hidden" name="rdv_id" value="<?= $r['rdv_id'] ?>">
                        <select name="statut">
                            <option value="en attente" <?= $r['statut'] === 'en attente' ? 'selected' : '' ?>>en attente</option>
                            <option value="confirmé" <?= $r['statut'] === 'confirmé' ? 'selected' : '' ?>>confirmé</option>
                            <option value="annulé" <?= $r['statut'] === 'annulé' ? 'selected' : '' ?>>annulé</option>
                        </select>
                        <button type="submit">Mettre à jour</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>

</body>
</html>
