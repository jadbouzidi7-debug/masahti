<?php
require_once __DIR__ . '/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$pseudo = $_POST['pseudo'] ?? '';
$mot = $_POST['mot_de_passe'] ?? '';

if (empty($pseudo) || empty($mot)) {
    echo 'Veuillez fournir le pseudo et le mot de passe.';
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT user_id, password FROM users WHERE pseudo = ? LIMIT 1');
    $stmt->execute([$pseudo]);
    $user = $stmt->fetch();

    if ($user && password_verify($mot, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        header('Location: rendez_vous_nouveau.php');
        exit;
    } else {
        echo 'Identifiants incorrects.';
        exit;
    }
} catch (PDOException $e) {
    echo 'Erreur serveur.';
    exit;
}

?>