<?php
require_once __DIR__ . '/db.php';
$sql = file_get_contents(__DIR__ . '/migration_medecins.sql');
if ($sql === false) {
    echo "Impossible de charger migration_medecins.sql\n";
    exit(1);
}
try {
    $pdo->exec($sql);
    echo "Migration exécutée avec succès\n";
} catch (PDOException $e) {
    echo "Erreur PDO : " . $e->getMessage() . "\n";
    exit(1);
}
