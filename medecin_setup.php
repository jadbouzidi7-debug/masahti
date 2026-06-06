<?php
require_once __DIR__ . '/db.php';

// Ce script aide à initialiser les accès médecin
// À exécuter une seule fois après la migration SQL

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'init_medecins') {
        try {
            // Récupérer tous les médecins sans email/password
            $stmt = $pdo->query('SELECT medecin_id, nom, email, password FROM medecins');
            $medecins = $stmt->fetchAll();
            
            echo '<h3>Médecins sans accès configuré :</h3>';
            echo '<table border="1" cellpadding="10">';
            echo '<tr><th>ID</th><th>Nom</th><th>Email</th><th>Statut</th></tr>';
            
            foreach ($medecins as $m) {
                $status = ($m['email'] && $m['password']) ? '✓ Configuré' : '✗ À configurer';
                echo '<tr>';
                echo '<td>' . $m['medecin_id'] . '</td>';
                echo '<td>' . htmlspecialchars($m['nom']) . '</td>';
                echo '<td>' . htmlspecialchars($m['email'] ?? 'N/A') . '</td>';
                echo '<td>' . $status . '</td>';
                echo '</tr>';
            }
            echo '</table>';
            
        } catch (PDOException $e) {
            echo 'Erreur : ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration Médecins</title>
    <style>
        body { font-family: Arial; max-width: 800px; margin: 50px auto; padding: 20px; }
        h1 { color: #cc0000; }
        .warning { background: #fff3cd; padding: 15px; border-radius: 4px; color: #856404; margin-bottom: 20px; }
        table { margin: 20px 0; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px; border: 1px solid #ddd; }
        th { background: #f9f9f9; }
        code { background: #f5f5f5; padding: 2px 5px; border-radius: 3px; }
        .btn { padding: 10px 20px; background: #cc0000; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #990000; }
    </style>
</head>
<body>
    <h1>Configuration - Accès Médecins</h1>
    
    <div class="warning">
        ⚠️ <strong>Important :</strong> Vous devez d'abord exécuter le fichier de migration SQL 
        (<code>migration_medecins.sql</code>) pour ajouter les colonnes d'authentification à la table medecins.
    </div>

    <h2>Instructions :</h2>
    <ol>
        <li>Exécutez <code>migration_medecins.sql</code> dans phpMyAdmin</li>
        <li>Pour chaque médecin, exécutez une commande SQL comme :
            <pre><code>UPDATE medecins 
SET email = 'nom@example.com', 
    password = MD5('password123')
WHERE medecin_id = 1;</code></pre>
        </li>
        <li>Ensuite, les médecins pourront se connecter via <a href="medecin_login.html">medecin_login.html</a></li>
    </ol>

    <h2>Vérifier le statut :</h2>
    <form method="POST">
        <input type="hidden" name="action" value="init_medecins">
        <button type="submit" class="btn">Voir le statut des médecins</button>
    </form>

    <h2>Exemple de mise à jour</h2>
    <p>Exécutez cette requête SQL pour chaque médecin :</p>
    <pre><code>-- Médecin 1 : Mejda Bouzidi
UPDATE medecins 
SET email = 'mejda@masahati.com', 
    password = MD5('medecin123')
WHERE medecin_id = 1;</code></pre>

    <p><a href="medecin_login.html">← Retour à la connexion médecin</a></p>
</body>
</html>
