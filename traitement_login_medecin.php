<?php
require_once __DIR__ . '/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: medecin_login.html');
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo 'Veuillez fournir votre email et votre mot de passe.';
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT medecin_id, nom, email, password FROM medecins WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $medecin = $stmt->fetch();

    if ($medecin && password_verify($password, $medecin['password'])) {
        session_regenerate_id(true);
        $_SESSION['medecin_id'] = $medecin['medecin_id'];
        $_SESSION['medecin_nom'] = $medecin['nom'];
        header('Location: medecin_dashboard.php');
        exit;
    } else {
        echo 'Email ou mot de passe incorrect.';
        exit;
    }
} catch (PDOException $e) {
    echo 'Erreur serveur.';
    exit;
}
?>
