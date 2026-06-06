<?php
require_once __DIR__ . '/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: gestion.php');
    exit;
}

$nom = trim($_POST['nom'] ?? '');
$specialite_id = intval($_POST['specialite_id'] ?? 0);
$ville_id = intval($_POST['ville_id'] ?? 0);
$adresse = trim($_POST['adresse'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($nom === '' || $specialite_id <= 0 || $ville_id <= 0 || $email === '' || $password === '') {
    echo 'Données incomplètes.';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Email invalide.';
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare('INSERT INTO medecins (nom, specialite_id, ville_id, adresse, telephone, email, password) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$nom, $specialite_id, $ville_id, $adresse, $telephone, $email, $passwordHash]);
    header('Location: gestion.php');
    exit;
} catch (PDOException $e) {
    if (!empty($e->errorInfo[1]) && $e->errorInfo[1] === 1062) {
        echo 'Un médecin existe déjà avec cet email.';
    } else {
        echo 'Erreur: ' . htmlspecialchars($e->getMessage());
    }
    exit;
}

?>
