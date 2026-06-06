<?php
session_start();

// Redirect to login if not authenticated
if (empty($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">

<title>Réservation - Masahati</title>

<style>
:root {
    --red: #cc0000;
    --red-dark: #990000;
    --surface: #ffffff;
    --surface-alt: #fff5f5;
    --text: #222222;
    --muted: #666666;
    --shadow: 0 30px 80px rgba(0, 0, 0, 0.12);
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    font-family: 'Inter', Arial, sans-serif;
    background: radial-gradient(circle at top left, rgba(204, 0, 0, 0.12), transparent 30%), #fff;
    color: var(--text);
}

.container {
    width: min(760px, 100%);
    margin: 48px auto;
    padding: 32px;
    background: var(--surface);
    border-radius: 32px;
    box-shadow: var(--shadow);
}

.title {
    color: var(--red);
    margin-bottom: 24px;
    text-align: center;
    font-size: clamp(2rem, 2.5vw, 2.8rem);
}

.header-nav {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    align-items: center;
    margin-bottom: 32px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(204, 0, 0, 0.12);
}

.header-nav a {
    color: var(--red);
    text-decoration: none;
    font-weight: 700;
}

.header-nav a:hover {
    text-decoration: underline;
}

.input-group {
    margin-bottom: 22px;
}

.input-group label {
    display: block;
    margin-bottom: 10px;
    font-weight: 700;
}

.input-group input,
.input-group select,
textarea {
    width: 100%;
    padding: 14px 16px;
    border-radius: 18px;
    border: 1px solid #e5e0e0;
    background: #faf7f7;
    font-size: 1rem;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.input-group input:focus,
.input-group select:focus,
textarea:focus {
    outline: none;
    border-color: rgba(204, 0, 0, 0.4);
    box-shadow: 0 0 0 4px rgba(204, 0, 0, 0.08);
}

.form-group {
    background: var(--surface-alt);
    padding: 24px;
    border-left: 4px solid var(--red);
    border-radius: 22px;
    margin-bottom: 24px;
}

.button-group {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    margin-top: 24px;
}

.btn {
    flex: 1;
    min-width: 160px;
    padding: 16px 20px;
    border: none;
    border-radius: 999px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-primary {
    background: var(--red);
    color: white;
    box-shadow: 0 18px 30px rgba(204, 0, 0, 0.24);
}

.btn-primary:hover {
    transform: translateY(-2px);
    background: var(--red-dark);
}

.btn-secondary {
    background: #f4f4f4;
    color: var(--text);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
}

.btn-secondary:hover {
    background: #e8e8e8;
}

.error {
    color: #d32f2f;
    font-size: 14px;
    margin-top: 6px;
    display: none;
}

.success-message {
    display: none;
    margin-bottom: 24px;
    padding: 16px 18px;
    border-radius: 18px;
    background: #eff6ee;
    color: #18632f;
}

@media (max-width: 760px) {
    .container {
        margin: 24px 16px;
        padding: 24px;
    }

    .header-nav {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
</head>

<body>

<div class="container">

<div class="header-nav">
    <h1 style="margin: 0; color: #cc0000;">Masahati</h1>
    <a href="index1.html">← Accueil</a>
</div>

<h2 class="title">
Prendre un Rendez-vous
</h2>

<div class="success-message" id="successMsg">
    ✓ Redirection en cours...
</div>

<form id="rdvForm" action="save_rdv.php" method="POST" onsubmit="return validateForm(event)">

<div class="form-group">
    <div class="input-group">
        <label for="doctor">👨‍⚕️ Choisir un Docteur <span style="color: red;">*</span></label>
        <select name="doctor_id" id="doctor" required>
            <option value="">-- Sélectionnez un docteur --</option>
        </select>
        <div class="error" id="doctorError">Veuillez sélectionner un docteur</div>
    </div>
</div>

<div class="form-group">
    <div class="input-group">
        <label for="date">📅 Date du rendez-vous <span style="color: red;">*</span></label>
        <input type="date" id="date" name="date_rdv" required>
        <div class="error" id="dateError">Veuillez sélectionner une date</div>
    </div>

    <div class="input-group">
        <label for="time">⏰ Heure <span style="color: red;">*</span></label>
        <input type="time" id="time" name="heure_rdv" required>
        <div class="error" id="timeError">Veuillez sélectionner une heure</div>
    </div>
</div>

<div class="button-group">
    <button type="submit" class="btn btn-primary" id="confirmBtn">
        ✓ Confirmer le Rendez-vous
    </button>
    <a href="index1.html" class="btn btn-secondary">Retour à l'accueil</a>
</div>

</form>

<script>
const preselectedDoctorId = new URLSearchParams(window.location.search).get('medecin_id');

// Load doctors from server
function loadDoctors() {
    fetch('get_medecins.php')
        .then(r => r.json())
        .then(data => {
            const sel = document.getElementById('doctor');
            data.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.medecin_id;
                opt.textContent = m.nom + ' - ' + (m.adresse || '');
                if (preselectedDoctorId && opt.value === preselectedDoctorId) {
                    opt.selected = true;
                }
                sel.appendChild(opt);
            });
        })
        .catch(err => {
            console.error('Erreur lors du chargement des médecins:', err);
            document.getElementById('doctorError').textContent = 'Erreur lors du chargement des médecins';
            document.getElementById('doctorError').style.display = 'block';
        });
}

// Validate form before submission
function validateForm(event) {
    const doctor = document.getElementById('doctor').value;
    const date = document.getElementById('date').value;
    const time = document.getElementById('time').value;
    
    let isValid = true;
    
    // Reset error messages
    document.getElementById('doctorError').style.display = 'none';
    document.getElementById('dateError').style.display = 'none';
    document.getElementById('timeError').style.display = 'none';
    
    // Validate doctor
    if (!doctor) {
        document.getElementById('doctorError').style.display = 'block';
        isValid = false;
    }
    
    // Validate date
    if (!date) {
        document.getElementById('dateError').style.display = 'block';
        isValid = false;
    } else {
        // Check if date is in the past
        const selectedDate = new Date(date);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            document.getElementById('dateError').textContent = 'Veuillez sélectionner une date future';
            document.getElementById('dateError').style.display = 'block';
            isValid = false;
        }
    }
    
    // Validate time
    if (!time) {
        document.getElementById('timeError').style.display = 'block';
        isValid = false;
    }
    
    if (isValid) {
        // Show loading message
        document.getElementById('successMsg').style.display = 'block';
        document.getElementById('confirmBtn').disabled = true;
        document.getElementById('confirmBtn').textContent = '⏳ Traitement...';
    }
    
    return isValid;
}

// Load doctors on page load
window.addEventListener('DOMContentLoaded', loadDoctors);
</script>

</body>
</html>
