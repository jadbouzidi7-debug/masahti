<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masahti - Enregistrement</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-section">
            <h1 class="welcome-title">Bienvenue Masahti avec vous</h1>

            <form id="registration-form" action="traitement_inscription.php" method="POST">
                
                <div class="input-group">
                    <label for="nom">Nom:</label>
                    <input type="text" id="nom" name="nom" placeholder="" required>
                </div>

                <div class="input-group">
                    <label for="prenom">Prenom:</label>
                    <input type="text" id="prenom" name="prenom" placeholder="" required>
                </div>

                <div class="input-group">
                    <label for="telephone">Telephone:</label>
                    <input type="tel" id="telephone" name="telephone" placeholder="" pattern="[0-9]{8,15}" required>
                </div>

                <div class="input-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" placeholder="" required>
                    <small id="email-error" class="error-message"></small>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-red" id="enregistrer">enregistrer</button>
                    <button type="button" class="btn btn-red" id="suivant">suivant</button>
                </div>

            </form>
        </div>

        <div class="logo-section">
           <img src="monlogo.jpg" alt="Logo Masahti Emergency Medicine">
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>