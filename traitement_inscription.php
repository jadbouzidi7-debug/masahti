<?php
require_once __DIR__ . '/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: inscription.html');
    exit;
}

$required = ['nom','prenom','telephone','email','mot_de_passe','confirm_password'];
foreach ($required as $f) {
    if (empty($_POST[$f])) {
        echo 'Champ manquant: ' . htmlspecialchars($f);
        exit;
    }
}

$nom = trim($_POST['nom']);
$prenom = trim($_POST['prenom']);
$telephone = trim($_POST['telephone']);
$email = trim($_POST['email']);
$pseudo = !empty($_POST['pseudo']) ? trim($_POST['pseudo']) : $email;
$mot = $_POST['mot_de_passe'];
$confirm = $_POST['confirm_password'];

if ($mot !== $confirm) {
    echo 'Les mots de passe ne correspondent pas.';
    exit;
}

$passwordHash = password_hash($mot, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare('INSERT INTO users (nom, prenom, telephone, email, pseudo, password) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$nom, $prenom, $telephone, $email, $pseudo, $passwordHash]);
    header('Location: login.html');
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        echo 'Un compte existe déjà avec ces informations.';
    } else {
        echo 'Erreur serveur : ' . $e->getMessage();
    }
    exit;
}

?>