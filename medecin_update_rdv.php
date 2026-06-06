<?php
require_once __DIR__ . '/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: medecin_dashboard.php');
    exit;
}

$rdv_id = intval($_POST['rdv_id'] ?? 0);
$medecin_id = intval($_POST['medecin_id'] ?? 0);
$statut = $_POST['statut'] ?? '';

if ($rdv_id <= 0 || !in_array($statut, ['en attente', 'confirmé', 'annulé'])) {
    header('Location: medecin_dashboard.php');
    exit;
}

try {
    // Vérifier que le RDV appartient bien au médecin connecté
    $checkStmt = $pdo->prepare('SELECT rdv_id FROM rendez_vous WHERE rdv_id = ? AND medecin_id = ?');
    $checkStmt->execute([$rdv_id, $medecin_id]);
    
    if (!$checkStmt->fetch()) {
        // Le RDV n'appartient pas à ce médecin
        header('Location: medecin_dashboard.php');
        exit;
    }
    
    // Mettre à jour le statut
    $stmt = $pdo->prepare('UPDATE rendez_vous SET statut = ? WHERE rdv_id = ? AND medecin_id = ?');
    $stmt->execute([$statut, $rdv_id, $medecin_id]);
    
    header('Location: medecin_dashboard.php');
    exit;
} catch (PDOException $e) {
    echo 'Erreur: ' . htmlspecialchars($e->getMessage());
    exit;
}
?>
