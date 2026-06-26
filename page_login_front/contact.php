<?php
session_start();
require_once 'traitements/session_info.php';

$succes = ($_GET['succes'] ?? '') === '1';
$erreur = $_GET['erreur'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Contact - UpcycleConnect</title>
    <style>
        .contact-grille {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        .contact-infos, .contact-form {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            border: 1px solid var(--couleur-bordure);
        }
        .contact-info-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid var(--couleur-bordure);
        }
        .contact-info-item:last-child { border-bottom: none; }
        .contact-info-icon {
            width: 3rem; height: 3rem;
            background: var(--premiere-couleur-claire);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .contact-info-icon i { font-size: 1.3rem; color: var(--premiere-couleur); }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--texte-sombre); }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid var(--couleur-bordure);
            border-radius: 0.5rem;
            font-family: var(--police-corps);
            outline: none;
            box-sizing: border-box;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus { border-color: var(--premiere-couleur); }
        .btn-envoyer {
            background: var(--premiere-couleur);
            color: white; border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600; cursor: pointer; width: 100%;
        }
        .btn-envoyer:hover { background: var(--premiere-couleur-foncee); }
        @media (max-width: 768px) {
            .contact-grille { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre"><?= __('contact_titre') ?></h1>
                <p><?= __('contact_sous_titre') ?></p>
            </div>
            <i class='bx bx-envelope' style="font-size:3rem; color:var(--premiere-couleur);"></i>
        </div>

        <?php if ($succes): ?>
            <div class="alerte alerte--succes">
                <i class='bx bx-check-circle'></i> <?= __('contact_succes') ?>
            </div>
        <?php elseif ($erreur === 'champs'): ?>
            <div class="alerte alerte--erreur">
                <i class='bx bx-error-circle'></i> <?= __('contact_erreur_champs') ?>
            </div>
        <?php endif; ?>

        <?php if (!$succes): ?>
        <div class="contact-grille">
            <div class="contact-infos">
                <h2 class="section__titre" style="margin-top:0;"><?= __('contact_coordonnees') ?></h2>
                <div class="contact-info-item">
                    <div class="contact-info-icon"><i class='bx bx-map'></i></div>
                    <div>
                        <strong><?= __('contact_adresse') ?></strong><br>
                        174 rue La Fayette<br>
                        75010 Paris, France
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-info-icon"><i class='bx bx-phone'></i></div>
                    <div>
                        <strong><?= __('contact_telephone') ?></strong><br>
                        +33 (0)1 23 45 67 89
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-info-icon"><i class='bx bx-envelope'></i></div>
                    <div>
                        <strong><?= __('contact_email_lbl') ?></strong><br>
                        contact@upcycleconnect.fr
                    </div>
                </div>
                <div class="contact-info-item">
                    <div class="contact-info-icon"><i class='bx bx-time'></i></div>
                    <div>
                        <strong><?= __('contact_horaires') ?></strong><br>
                        <?= __('contact_horaires_sem') ?><br>
                        <?= __('contact_horaires_sam') ?>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <h2 class="section__titre" style="margin-top:0;"><?= __('contact_form_titre') ?></h2>
                <form method="POST" action="traitements/contact_send.php">
                    <div class="form-group">
                        <label for="nom"><?= __('contact_nom') ?></label>
                        <input type="text" id="nom" name="nom"
                               placeholder="<?= htmlspecialchars(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) ?>"
                               value="<?= htmlspecialchars(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) ?>"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="email"><?= __('contact_email') ?></label>
                        <input type="email" id="email" name="email"
                               value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                               placeholder="adresse@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="sujet"><?= __('contact_sujet') ?></label>
                        <select id="sujet" name="sujet">
                            <option><?= __('contact_sujet_general') ?></option>
                            <option><?= __('contact_sujet_tech') ?></option>
                            <option><?= __('contact_sujet_part') ?></option>
                            <option><?= __('contact_sujet_signal') ?></option>
                            <option><?= __('contact_sujet_autre') ?></option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message"><?= __('contact_message') ?></label>
                        <textarea id="message" name="message" rows="5" placeholder="<?= __('contact_message_ph') ?>" required></textarea>
                    </div>
                    <button type="submit" class="btn-envoyer"><i class='bx bx-send'></i> <?= __('contact_envoyer') ?></button>
                </form>
            </div>
        </div>

        <?php endif; ?>

    </main>

    <?php require_once 'includes/particulier_footer.php'; ?>
    <script src="assets/js/accueil.js"></script>
</body>
</html>
