<?php
require_once 'traitements/login.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Connexion - UpcycleConnect</title>
</head>
<body>
    <div class="connexion">
        <div class="connexion__contenu">
            <div class="connexion__image">
                <img src="assets/img/logo-recyclage.png" alt="Logo UpcycleConnect">
            </div>

            <div class="connexion__formulaires">
                <form action="" method="post" class="connexion__inscription visible" id="connexion-form">
                    <h1 class="connexion__titre"><?= __('login_titre') ?></h1>

                    <div class="connexion__onglets">
                        <span class="connexion__onglet actif" data-type="particulier"><?= __('login_particulier') ?></span>
                        <span class="connexion__onglet" data-type="pro"><?= __('login_professionnel') ?></span>
                        <span class="connexion__onglet" data-type="salarie"><?= __('login_salarie') ?></span>
                    </div>
                    <input type="hidden" id="type-utilisateur" value="particulier">

                    <?php if (isset($_GET['succes']) && $_GET['succes'] === 'inscrit'): ?>
                        <p class="connexion__succes"><?= __('login_succes_inscription') ?></p>
                    <?php endif; ?>
                    <?php if ($erreur): ?>
                        <p class="connexion__erreur"><?= htmlspecialchars($erreur) ?></p>
                    <?php endif; ?>

                    <div class="connexion__zone">
                        <i class='bx bx-envelope connexion__icone'></i>
                        <input type="email" name="email" placeholder="<?= __('login_email') ?>" class="connexion__champ">
                    </div>

                    <div class="connexion__zone">
                        <i class='bx bx-lock-alt connexion__icone'></i>
                        <input type="password" name="mdp" placeholder="<?= __('login_mdp') ?>" class="connexion__champ">
                    </div>

                    <a href="#" class="connexion__oublie" id="mot-de-passe-oublie"><?= __('login_mdp_oublie') ?></a>

                    <button type="submit" class="connexion__bouton"><?= __('login_se_connecter') ?></button>

                    <div>
                        <span class="connexion__compte"><?= __('login_pas_de_compte') ?></span>
                        <span class="connexion__inscription-lien" id="creer-compte"><?= __('login_sinscrire') ?></span>
                    </div>

                    <div style="margin-top:1rem; text-align:center;">
                        <?php lang_switcher(); ?>
                    </div>
                </form>

                <form action="traitements/inscription.php" method="POST" class="connexion__creation cache" id="creation-form">
                    <h1 class="connexion__titre"><?= __('login_creer_compte') ?></h1>

                    <div class="connexion__onglets">
                         <span class="connexion__onglet actif" data-type="particulier"><?= __('login_particulier') ?></span>
                         <span class="connexion__onglet" data-type="pro"><?= __('login_professionnel') ?></span>
                    </div>
                    <input type="hidden" id="type-inscription" name="role" value="particulier">

                    <?php
                    $erreur_inscription = $_GET['erreur_inscription'] ?? null;
                    $messages_erreur = [
                        'champs' => __('inscription_err_champs'),
                        'email'  => __('inscription_err_email'),
                        'mdp'    => __('inscription_err_mdp'),
                        'api'    => __('inscription_err_api'),
                    ];
                    if ($erreur_inscription && isset($messages_erreur[$erreur_inscription])): ?>
                        <p class="connexion__erreur"><?= $messages_erreur[$erreur_inscription] ?></p>
                    <?php endif; ?>

                    <div class="connexion__zone">
                        <i class='bx bx-user connexion__icone'></i>
                        <input type="text" name="nom" placeholder="<?= __('inscription_nom') ?>" class="connexion__champ" required>
                    </div>

                    <div class="connexion__zone">
                        <i class='bx bx-user connexion__icone'></i>
                        <input type="text" name="prenom" placeholder="<?= __('inscription_prenom') ?>" class="connexion__champ" required>
                    </div>

                    <div class="connexion__zone">
                        <i class='bx bx-envelope connexion__icone'></i>
                        <input type="email" name="email" placeholder="Email" class="connexion__champ" required>
                    </div>

                    <div class="connexion__zone">
                        <i class='bx bx-lock-alt connexion__icone'></i>
                        <input type="password" name="mdp" placeholder="<?= __('login_mdp') ?>" class="connexion__champ" required>
                    </div>

                    <button type="submit" class="connexion__bouton"><?= __('inscription_creer') ?></button>

                    <div>
                        <span class="connexion__compte"><?= __('inscription_deja_compte') ?></span>
                        <span class="connexion__connexion-lien" id="connecter"><?= __('login_se_connecter') ?></span>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/http.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
