<?php
session_start();
require_once 'traitements/session_info.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Mon profil - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">

        <!-- Bannière -->
        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre">Mon profil</h1>
                <p>Gérez vos informations personnelles et votre sécurité</p>
            </div>
            <div class="profil-icone-avatar">
                <i class='bx bx-user'></i>
            </div>
        </div>

        <!-- Messages succès / erreur -->
        <?php $succes = $_GET['succes'] ?? null; $erreur = $_GET['erreur'] ?? null; ?>
        <?php if ($succes === 'profil'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Profil mis à jour avec succès.</div>
        <?php elseif ($succes === 'mdp'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Mot de passe modifié.</div>
        <?php elseif ($erreur === 'api'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors de la mise à jour.</div>
        <?php elseif ($erreur === 'mdp'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Les mots de passe ne correspondent pas.</div>
        <?php elseif ($erreur === 'champs'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Veuillez remplir tous les champs.</div>
        <?php endif; ?>

        <div class="profil-grille">

            <!-- Informations personnelles -->
            <div class="profil-carte">
                <h2 class="profil-carte__titre">
                    <i class='bx bx-edit-alt'></i> Mes informations
                </h2>
                <form method="POST" action="traitements/profil_update.php">
                    <input type="hidden" name="retour" value="profil_particulier.php">
                    <div class="profil-champ">
                        <label>Prénom</label>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom'] ?? '') ?>" required>
                    </div>
                    <div class="profil-champ">
                        <label>Nom</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($user['nom'] ?? '') ?>" required>
                    </div>
                    <div class="profil-champ">
                        <label>Adresse email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                    </div>
                    <div class="profil-champ">
                        <label>Rôle</label>
                        <input type="text" value="<?= htmlspecialchars(ucfirst($user['role'] ?? '')) ?>" disabled>
                    </div>
                    <button type="submit" class="profil-btn profil-btn--principal">
                        <i class='bx bx-save'></i> Enregistrer les modifications
                    </button>
                </form>
            </div>
            
            <div class="profil-carte">
                <h2 class="profil-carte__titre">
                    <i class='bx bx-lock-alt'></i> Sécurité
                </h2>
                <form method="POST" action="traitements/mdp_update.php">
                    <input type="hidden" name="retour" value="profil_particulier.php">
                    <div class="profil-champ">
                        <label>Nouveau mot de passe</label>
                        <input type="password" name="mdp" placeholder="Minimum 6 caractères" required minlength="6">
                    </div>
                    <div class="profil-champ">
                        <label>Confirmer le mot de passe</label>
                        <input type="password" name="mdp_confirm" placeholder="Répétez le mot de passe" required minlength="6">
                    </div>
                    <div class="alerte-mdp">
                        <i class='bx bx-info-circle'></i>
                        Après modification, vous serez reconnecté automatiquement.
                    </div>
                    <button type="submit" class="profil-btn profil-btn--mdp">
                        <i class='bx bx-lock-open-alt'></i> Modifier le mot de passe
                    </button>
                </form>

                <div class="profil-info-compte">
                    <p class="profil-info-compte__titre">Infos compte</p>
                    <div class="profil-info-ligne">
                        <i class='bx bx-leaf'></i>
                        Score upcycling :
                        <span class="profil-score">
                            <i class='bx bx-recycle'></i>
                            <?= htmlspecialchars($user['upcycling_score'] ?? 0) ?> kg
                        </span>
                    </div>
                    <div class="profil-info-ligne">
                        <i class='bx bx-fingerprint'></i>
                        <code><?= htmlspecialchars($user['id_user'] ?? '') ?></code>
                    </div>
                </div>
            </div>

        </div>

    </main>

    <?php require_once 'includes/particulier_footer.php'; ?>
    <script src="assets/js/accueil.js"></script>
</body>
</html>
