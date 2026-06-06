<?php

if (!isset($_SESSION['user_id'])) {

    header("Location: index.php");
    exit();
}

try {
 
    $villes = $pdo->query("SELECT id, nom_ville FROM localisations ORDER BY nom_ville")->fetchAll(PDO::FETCH_ASSOC);


    $specialites = $pdo->query("SELECT id, nom_specialite FROM specialites ORDER BY nom_specialite")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
  
    die("Erreur de base de données lors du chargement des options : " . $e->getMessage());
}
?>

