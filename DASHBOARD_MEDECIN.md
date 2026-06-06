# Dashboard Médecin - Guide d'Installation

## 📋 Description

Ce module ajoute un dashboard dédié aux médecins pour gérer et confirmer leurs rendez-vous. Chaque médecin ne peut voir et modifier que ses propres rendez-vous.

## 🚀 Installation

### Étape 1 : Migration de la base de données

Avant d'utiliser le dashboard médecin, vous devez ajouter les colonnes d'authentification à la table `medecins`.

1. Ouvrez **phpMyAdmin**
2. Sélectionnez la base de données `masahati_db`
3. Allez dans l'onglet **SQL**
4. Copiez et exécutez le contenu du fichier `migration_medecins.sql` :

```sql
ALTER TABLE `medecins` 
ADD COLUMN `email` varchar(150) UNIQUE DEFAULT NULL,
ADD COLUMN `password` varchar(255) DEFAULT NULL,
ADD COLUMN `telephone_perso` varchar(20) DEFAULT NULL;
```

### Étape 2 : Configurer les accès médecins

Pour chaque médecin, vous devez ajouter un email et un mot de passe.

**Option A : Via phpMyAdmin (Recommandé)**

1. Dans phpMyAdmin, allez à la table `medecins`
2. Cliquez sur **Modifier** pour chaque médecin
3. Remplissez les champs `email` et `password`
4. Pour le mot de passe, utilisez la fonction **MD5()** ou **SHA2()**

**Exemple :**
```sql
UPDATE medecins 
SET email = 'mejda@masahati.com', 
    password = MD5('password123')
WHERE medecin_id = 1;

UPDATE medecins 
SET email = 'ali@masahati.com', 
    password = MD5('password456')
WHERE medecin_id = 2;
```

**Option B : Via le formulaire de configuration**

1. Accédez à `http://localhost/pgjk/medecin_setup.php`
2. Cliquez sur "Voir le statut des médecins" pour afficher les médecins configurés
3. Utilisez les requêtes SQL proposées pour configurer chaque médecin

## 📁 Fichiers Créés

| Fichier | Fonction |
|---------|----------|
| `medecin_login.html` | Formulaire de connexion médecin |
| `traitement_login_medecin.php` | Authentification médecin |
| `medecin_dashboard.php` | Dashboard avec liste des RDV |
| `medecin_update_rdv.php` | Mise à jour du statut d'un RDV |
| `medecin_logout.php` | Déconnexion médecin |
| `medecin_setup.php` | Page de configuration et vérification |
| `migration_medecins.sql` | Script de migration SQL |

## 🔐 Sécurité

✅ Chaque médecin ne peut voir que ses propres rendez-vous
✅ Vérification de l'authentification sur chaque page
✅ Validation de l'accès au RDV avant mise à jour
✅ Utilisation de prepared statements pour éviter les injections SQL

## 🎯 Utilisation

### Pour les Médecins

1. Allez sur `http://localhost/pgjk/medecin_login.html`
2. Connectez-vous avec votre email et mot de passe
3. Consultez votre dashboard avec les statistiques :
   - Total RDV
   - RDV en attente
   - RDV confirmés
   - RDV annulés
4. Pour chaque rendez-vous, vous pouvez :
   - Voir les détails du patient
   - Changer le statut (En attente → Confirmé → Annulé)
5. Cliquez sur "Déconnexion" pour vous déconnecter

### Pour l'Administrateur

1. Accédez à `http://localhost/pgjk/gestion.php` pour voir tous les rendez-vous
2. Accédez à `http://localhost/pgjk/medecin_setup.php` pour vérifier la configuration des médecins

## 📊 Accès

| Rôle | URL | Accès |
|------|-----|-------|
| Patient | `/index1.html` → Inscription & RDV | Ses propres RDV |
| Médecin | `/medecin_login.html` | Ses RDV + gestion statut |
| Admin | `/gestion.php` | Tous les RDV + tous les médecins |

## 🛠️ Troubleshooting

### Les médecins ne peuvent pas se connecter

**Cause :** Les colonnes email/password ne sont pas remplies

**Solution :** Exécutez les requêtes SQL d'initialisation

### Un médecin voit les RDV d'un autre médecin

**Cause :** Bug de sécurité

**Action :** Vérifiez les requêtes SQL dans `medecin_dashboard.php` et `medecin_update_rdv.php`

### Erreur de base de données

**Cause :** Connexion incorrecte

**Solution :** Vérifiez `db.php` et les identifiants MySQL

## 📧 Contact

Pour toute question ou problème, contactez l'administrateur système.
