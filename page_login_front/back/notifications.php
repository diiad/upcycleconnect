<?php
session_start();
require_once 'Http.php';
require_once '../traitements/session_info.php';
if (($user['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}
$token = $_SESSION['token'] ?? null;

// Récupère tous les utilisateurs pour le sélecteur destinataire
$rUsers = Http::get('http://localhost:8080/users', [], $token);
$users  = is_array($rUsers['data'] ?? null) ? $rUsers['data'] : [];

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Notifications — Admin</title>
    <style>
        .notif-form { background: white; border-radius: 1rem; padding: 2rem; border: 1px solid var(--couleur-bordure); margin-bottom: 2rem; }
        .notif-form h2 { margin: 0 0 1.5rem; font-size: 1.1rem; color: var(--premiere-couleur-foncee); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-group { display: flex; flex-direction: column; gap: .4rem; margin-bottom: 1rem; }
        .form-group label { font-size: .85rem; font-weight: 600; color: #555; }
        .form-group input, .form-group select, .form-group textarea {
            border: 1px solid var(--couleur-bordure); border-radius: .6rem;
            padding: .6rem .9rem; font-size: .9rem; font-family: inherit;
        }
        .form-group textarea { resize: vertical; min-height: 80px; }
        .badge-type {
            display: inline-block; padding: .2rem .6rem; border-radius: 1rem;
            font-size: .75rem; font-weight: 600;
        }
        .badge-info       { background: #e3f2fd; color: #1565c0; }
        .badge-validation { background: #e8f5e9; color: #2e7d32; }
        .badge-evenement  { background: #fff3e0; color: #e65100; }
        .badge-message    { background: #f3e5f5; color: #6a1b9a; }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Notifications</h1>
                <p>Envoyer des notifications aux utilisateurs de la plateforme.</p>
            </div>
            <i class='bx bx-bell' style="font-size:3rem; color:var(--premiere-couleur);"></i>
        </div>

        <?php if ($succes): ?>
            <div class="alerte alerte--succes" style="margin-bottom:1rem;">
                <i class='bx bx-check-circle'></i>
                <?= $succes === 'tous' ? 'Notification envoyée à tous les utilisateurs.' : 'Notification envoyée avec succès.' ?>
            </div>
        <?php elseif ($erreur): ?>
            <div class="alerte alerte--erreur" style="margin-bottom:1rem;">
                <i class='bx bx-error-circle'></i> Erreur lors de l'envoi.
            </div>
        <?php endif; ?>

        <!-- Formulaire d'envoi -->
        <div class="notif-form">
            <h2><i class='bx bx-send'></i> Envoyer une notification</h2>
            <form method="POST" action="traitements/notif_send.php">

                <div class="form-row">
                    <div class="form-group">
                        <label>Destinataire</label>
                        <select name="destinataire" required>
                            <option value="tous">— Tous les utilisateurs —</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= htmlspecialchars($u['id_user']) ?>">
                                    <?= htmlspecialchars(($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '') . ' (' . ($u['role'] ?? '') . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Type</label>
                        <select name="type">
                            <option value="info">Info</option>
                            <option value="validation">Validation</option>
                            <option value="evenement">Événement</option>
                            <option value="message">Message</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Titre</label>
                    <input type="text" name="titre" placeholder="Ex : Votre objet a été validé" required maxlength="200">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" placeholder="Corps de la notification..." required></textarea>
                </div>

                <button type="submit" class="bouton bouton--primaire">
                    <i class='bx bx-send'></i> Envoyer
                </button>
            </form>
        </div>

    </main>
    <?php require_once 'includes/footer.php'; ?>
</body>
</html>
