<?php
require_once __DIR__ . '/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: gestion.php');
    exit;
}

$rdv_id = intval($_POST['rdv_id'] ?? 0);
$statut = $_POST['statut'] ?? '';

if ($rdv_id <= 0 || !in_array($statut, ['en attente','confirmé','annulé'])) {
    header('Location: gestion.php');
    exit;
}

try {
    $stmt = $pdo->prepare('UPDATE rendez_vous SET statut = ? WHERE rdv_id = ?');
    $stmt->execute([$statut, $rdv_id]);
    header('Location: gestion.php');
    exit;
} catch (PDOException $e) {
    echo 'Erreur: ' . $e->getMessage();
    exit;
}

?>
