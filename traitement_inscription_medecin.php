<?php
require_once __DIR__ . '/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: inscription_medecin.html');
    exit;
}

$required = ['nom', 'prenom', 'ville', 'telephone', 'email', 'mot_de_passe', 'confirm_password', 'cnom', 'specialite'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        echo 'Champ manquant : ' . htmlspecialchars($field);
        exit;
    }
}

$nom = trim($_POST['nom']);
$prenom = trim($_POST['prenom']);
$ville = trim($_POST['ville']);
$telephone = trim($_POST['telephone']);
$email = trim($_POST['email']);
$cnom = trim($_POST['cnom']);
$specialite = trim($_POST['specialite']);
$mot = $_POST['mot_de_passe'];
$confirm = $_POST['confirm_password'];

if ($mot !== $confirm) {
    echo 'Les mots de passe ne correspondent pas.';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Email invalide.';
    exit;
}

$passwordHash = password_hash($mot, PASSWORD_DEFAULT);

try {
    $emailColumn = $pdo->query("SHOW COLUMNS FROM medecins LIKE 'email'")->fetch();
    if (!$emailColumn) {
        echo 'Veuillez exécuter le fichier <strong>migration_medecins.sql</strong> pour ajouter les colonnes d\'authentification au tableau medecins.';
        exit;
    }

    $stmt = $pdo->prepare('SELECT id FROM specialites WHERE nom_specialite = ? LIMIT 1');
    $stmt->execute([$specialite]);
    $spec = $stmt->fetch();
    if ($spec) {
        $specialite_id = $spec['id'];
    } else {
        $stmt = $pdo->prepare('INSERT INTO specialites (nom_specialite) VALUES (?)');
        $stmt->execute([$specialite]);
        $specialite_id = $pdo->lastInsertId();
    }

    $stmt = $pdo->prepare('SELECT id FROM localisations WHERE nom_ville = ? LIMIT 1');
    $stmt->execute([$ville]);
    $villeRow = $stmt->fetch();
    if ($villeRow) {
        $ville_id = $villeRow['id'];
    } else {
        $stmt = $pdo->prepare('INSERT INTO localisations (nom_ville) VALUES (?)');
        $stmt->execute([$ville]);
        $ville_id = $pdo->lastInsertId();
    }

    $fullName = trim($nom . ' ' . $prenom);
    $adresse = 'CNOM: ' . $cnom . ' | Ville: ' . $ville;

    $stmt = $pdo->prepare('INSERT INTO medecins (nom, specialite_id, ville_id, adresse, telephone, email, password) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$fullName, $specialite_id, $ville_id, $adresse, $telephone, $email, $passwordHash]);

    header('Location: medecin_login.html');
    exit;
} catch (PDOException $e) {
    if (isset($e->errorInfo[1]) && $e->errorInfo[1] === 1062) {
        echo 'Un médecin existe déjà avec cet email.';
    } else {
        echo 'Erreur serveur : ' . htmlspecialchars($e->getMessage());
    }
    exit;
}
