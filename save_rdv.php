<?php
require_once __DIR__ . '/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: rendez_vous_nouveau.php');
    exit;
}

if (empty($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$medecin_id = isset($_POST['doctor_id']) ? (int) $_POST['doctor_id'] : 0;
$date_rdv = $_POST['date_rdv'] ?? null;
$heure_rdv = $_POST['heure_rdv'] ?? null;

if (!$medecin_id || !$date_rdv || !$heure_rdv) {
    echo 'Données manquantes pour le rendez-vous.';
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO rendez_vous (user_id, medecin_id, date_rdv, heure_rdv, statut) VALUES (?, ?, ?, ?, ? )');
    $stmt->execute([$user_id, $medecin_id, $date_rdv, $heure_rdv, 'en attente']);
    
    // Get the last inserted ID
    $rdv_id = $pdo->lastInsertId();
    
    header('Location: confirmation_rdv.php?rdv_id=' . $rdv_id);
    exit;
} catch (PDOException $e) {
    echo 'Erreur lors de l\'enregistrement du rendez-vous: ' . htmlspecialchars($e->getMessage());
    exit;
}

?>
