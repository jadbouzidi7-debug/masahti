<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $stmt = $pdo->query('SELECT medecin_id, nom, adresse, telephone, specialite_id, ville_id FROM medecins');
    $meds = [];
    while ($row = $stmt->fetch()) {
        $meds[] = $row;
    }
    echo json_encode($meds, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur']);
}

?>
