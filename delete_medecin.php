<?php
require_once __DIR__ . '/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: gestion.php');
    exit;
}

$id = intval($_POST['medecin_id'] ?? 0);
if ($id <= 0) {
    header('Location: gestion.php');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM medecins WHERE medecin_id = ?');
    $stmt->execute([$id]);
    header('Location: gestion.php');
    exit;
} catch (PDOException $e) {
    echo 'Erreur: ' . $e->getMessage();
    exit;
}

?>
